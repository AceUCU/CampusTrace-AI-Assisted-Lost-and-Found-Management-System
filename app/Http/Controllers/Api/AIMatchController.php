<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LostItem;
use App\Models\FoundItem;
use App\Models\Notification;
use App\Models\Verification;
use App\Models\AiMatchRejection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AIMatchController extends Controller
{
    /**
     * EXISTING SINGLE-PAIR COMPARISON.
     * Preserved for the Flutter mobile application.
     */
    public function compare(Request $request)
    {
        $validated = $request->validate([
            'lost_item_id' => 'required|integer|min:1|exists:lost_items,id',
            'found_item_id' => 'required|integer|min:1|exists:found_items,id',
        ]);

        $lostItem = LostItem::find($validated['lost_item_id']);
        $foundItem = FoundItem::find($validated['found_item_id']);

        if (!$lostItem || !$foundItem) {
            return response()->json([
                'success' => false,
                'message' => 'Lost or Found item report was not found.',
            ], 404);
        }

        $lostStatus = strtolower(trim((string) $lostItem->status));
        $foundStatus = strtolower(trim((string) $foundItem->status));

        if (
            $lostStatus === 'completed' ||
            $foundStatus === 'completed'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'This report has already been completed and cannot be matched again.',
            ], 409);
        }

        $hasCompletedVerification = Verification::where(
            function ($query) use ($lostItem, $foundItem) {
                $query->where('lost_item_id', $lostItem->id)
                    ->orWhere('found_item_id', $foundItem->id);
            }
        )
            ->whereRaw('LOWER(status) = ?', ['completed'])
            ->exists();

        if ($hasCompletedVerification) {
            return response()->json([
                'success' => false,
                'message' => 'This report is already associated with a completed verification and cannot be matched again.',
            ], 409);
        }

        if (!$lostItem->user_id || !$foundItem->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'One of the reports has no associated student.',
            ], 422);
        }

        if ((int) $lostItem->user_id === (int) $foundItem->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot compare reports belonging to the same student.',
            ], 422);
        }

        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model', 'gemini-2.5-flash');

        if (!$apiKey) {
            Log::error('Gemini API key is missing.');

            return response()->json([
                'success' => false,
                'message' => 'Gemini API key is missing from Laravel configuration.',
            ], 500);
        }

        try {
            $result = $this->analyzePair(
                $lostItem,
                $foundItem,
                $apiKey,
                $model
            );

            $score = max(
                0,
                min(100, (float) $result['match_confidence'])
            );

            $criteria = [];

            foreach ($result['criteria'] as $criterion) {
                if (!is_array($criterion)) {
                    continue;
                }

                $confidence = is_numeric($criterion['confidence'] ?? null)
                    ? (float) $criterion['confidence']
                    : 0;

                $criteria[] = [
                    'title' => (string) (
                        $criterion['title'] ?? 'AI Analysis'
                    ),
                    'description' => (string) (
                        $criterion['description'] ?? 'No explanation available.'
                    ),
                    'confidence' => max(0, min(1, $confidence)),
                    'status' => (string) (
                        $criterion['status'] ?? 'unknown'
                    ),
                ];
            }

            $matchStatus = $score >= 80
                ? 'High Match'
                : ($score >= 60 ? 'Possible Match' : 'Low Match');

            if ($score >= 60) {
                $updated = DB::transaction(function () use (
                    $lostItem,
                    $foundItem,
                    $score
                ) {
                    $lockedLostItem = LostItem::whereKey($lostItem->id)
                        ->lockForUpdate()
                        ->first();

                    $lockedFoundItem = FoundItem::whereKey($foundItem->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$lockedLostItem || !$lockedFoundItem) {
                        return false;
                    }

                    if (
                        strtolower(trim((string) $lockedLostItem->status)) === 'completed' ||
                        strtolower(trim((string) $lockedFoundItem->status)) === 'completed'
                    ) {
                        return false;
                    }

                    $hasCompletedVerification = Verification::where(
                        function ($query) use (
                            $lockedLostItem,
                            $lockedFoundItem
                        ) {
                            $query->where(
                                'lost_item_id',
                                $lockedLostItem->id
                            )->orWhere(
                                'found_item_id',
                                $lockedFoundItem->id
                            );
                        }
                    )
                        ->whereRaw('LOWER(status) = ?', ['completed'])
                        ->exists();

                    if ($hasCompletedVerification) {
                        return false;
                    }

                    $lockedLostItem->status = 'Matched';
                    $lockedLostItem->save();

                    $lockedFoundItem->status = 'Matched';
                    $lockedFoundItem->save();

                    $lostMessage = 'A possible match was found for your Lost Report #'
                        . $lockedLostItem->id
                        . ' (Found Report #'
                        . $lockedFoundItem->id
                        . '). AI confidence: '
                        . round($score, 1)
                        . '%.';

                    Notification::firstOrCreate(
                        [
                            'user_id' => $lockedLostItem->user_id,
                            'title' => 'AI Potential Match Found',
                            'message' => $lostMessage,
                        ],
                        [
                            'is_read' => false,
                        ]
                    );

                    $foundMessage = 'Your Found Report #'
                        . $lockedFoundItem->id
                        . ' may match Lost Report #'
                        . $lockedLostItem->id
                        . '. AI confidence: '
                        . round($score, 1)
                        . '%.';

                    Notification::firstOrCreate(
                        [
                            'user_id' => $lockedFoundItem->user_id,
                            'title' => 'AI Potential Match Found',
                            'message' => $foundMessage,
                        ],
                        [
                            'is_read' => false,
                        ]
                    );

                    return true;
                });

                if (!$updated) {
                    return response()->json([
                        'success' => false,
                        'message' => 'One of these reports has already been completed or is associated with a completed verification. It cannot be matched again.',
                    ], 409);
                }

                Log::info('Lost and Found reports updated to Matched', [
                    'lost_item_id' => $lostItem->id,
                    'found_item_id' => $foundItem->id,
                    'match_confidence' => $score,
                ]);
            }

            Log::info('AI item comparison completed', [
                'lost_item_id' => $lostItem->id,
                'found_item_id' => $foundItem->id,
                'match_confidence' => $score,
                'match_status' => $matchStatus,
            ]);

            return response()->json([
                'success' => true,
                'match_confidence' => round($score, 1),
                'match_status' => $matchStatus,
                'explanation' => (string) (
                    $result['explanation'] ?? ''
                ),
                'criteria' => $criteria,

                'lost_item' => [
                    'id' => $lostItem->id,
                    'name' => $lostItem->item_name,
                    'category' => $lostItem->category,
                    'brand' => $lostItem->brand,
                    'location' => $lostItem->last_seen_location,
                    'date' => $lostItem->date,
                    'description' => $lostItem->description,
                    'image_url' => $lostItem->image_url,
                    'status' => $score >= 60 ? 'Matched' : $lostItem->status,
                ],

                'found_item' => [
                    'id' => $foundItem->id,
                    'name' => $foundItem->item_name,
                    'category' => $foundItem->category,
                    'brand' => $foundItem->brand,
                    'location' => $foundItem->found_location,
                    'date' => $foundItem->date,
                    'description' => $foundItem->description,
                    'image_url' => $foundItem->image_url,
                    'status' => $score >= 60 ? 'Matched' : $foundItem->status,
                ],

                'notice' => 'AI results are estimates and do not prove ownership.',
            ], 200);

        } catch (\Throwable $e) {
            Log::error('AI item comparison failed', [
                'lost_item_id' => $lostItem->id,
                'found_item_id' => $foundItem->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to compare the reports. Please check your Gemini API configuration and Laravel logs.',
            ], 502);
        }
    }

    /**
     * AUTOMATIC COMPARISON FOR THE STUDENT WEB PORTAL.
     *
     * One selected Lost Item is compared against eligible
     * Found Items submitted by other students.
     *
     * Previously rejected Lost/Found pairs are excluded.
     */
    public function compareAll(Request $request)
    {
        $validated = $request->validate([
            'lost_item_id' => 'required|integer|min:1|exists:lost_items,id',
        ]);

        $lostItem = LostItem::find($validated['lost_item_id']);

        if (!$lostItem) {
            return response()->json([
                'success' => false,
                'message' => 'Lost Item report was not found.',
            ], 404);
        }

        if (!$lostItem->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'This Lost Item has no associated student.',
            ], 422);
        }

        if (strtolower(trim((string) $lostItem->status)) === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Completed Lost Item reports cannot be matched again.',
            ], 409);
        }

        $hasCompletedVerification = Verification::where(
            'lost_item_id',
            $lostItem->id
        )
            ->whereRaw('LOWER(status) = ?', ['completed'])
            ->exists();

        if ($hasCompletedVerification) {
            return response()->json([
                'success' => false,
                'message' => 'This Lost Item is already associated with a completed verification.',
            ], 409);
        }

        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model', 'gemini-2.5-flash');

        if (!$apiKey) {
            Log::error('Gemini API key is missing.');

            return response()->json([
                'success' => false,
                'message' => 'Gemini API key is missing from Laravel configuration.',
            ], 500);
        }

        /*
         * Find eligible Found Items belonging to other students.
         *
         * Exclude:
         * - Completed reports.
         * - Reports associated with completed verifications.
         * - Found Items previously rejected by this student
         *   for this particular Lost Item.
         */
        $foundItems = FoundItem::where('user_id', '!=', $lostItem->user_id)
            ->whereNotNull('user_id')
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhereRaw(
                        "LOWER(TRIM(status)) != ?",
                        ['completed']
                    );
            })
            ->whereDoesntHave('verifications', function ($query) {
                $query->whereRaw(
                    'LOWER(status) = ?',
                    ['completed']
                );
            })
            ->whereNotIn('id', function ($query) use ($lostItem) {
                $query->select('found_item_id')
                    ->from('ai_match_rejections')
                    ->where('user_id', $lostItem->user_id)
                    ->where('lost_item_id', $lostItem->id);
            })
            ->latest()
            ->get();

        if ($foundItems->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No eligible Found Item reports were available for comparison.',
                'lost_item' => [
                    'id' => $lostItem->id,
                    'name' => $lostItem->item_name,
                ],
                'total_candidates' => 0,
                'successful_comparisons' => 0,
                'failed_comparisons' => 0,
                'all_results' => [],
                'matches' => [],
                'notice' => 'AI results are estimates and do not prove ownership.',
            ], 200);
        }

        $matches = [];
        $failedComparisons = 0;

        foreach ($foundItems as $foundItem) {
            try {
                $result = $this->analyzePair(
                    $lostItem,
                    $foundItem,
                    $apiKey,
                    $model
                );

                $score = max(
                    0,
                    min(100, (float) $result['match_confidence'])
                );

                $matchStatus = $score >= 80
                    ? 'High Match'
                    : ($score >= 60 ? 'Possible Match' : 'Low Match');

                $criteria = [];

                foreach ($result['criteria'] as $criterion) {
                    if (!is_array($criterion)) {
                        continue;
                    }

                    $confidence = is_numeric($criterion['confidence'] ?? null)
                        ? (float) $criterion['confidence']
                        : 0;

                    $criteria[] = [
                        'title' => (string) (
                            $criterion['title'] ?? 'AI Analysis'
                        ),
                        'description' => (string) (
                            $criterion['description'] ?? 'No explanation available.'
                        ),
                        'confidence' => max(0, min(1, $confidence)),
                        'status' => (string) (
                            $criterion['status'] ?? 'unknown'
                        ),
                    ];
                }

                $matches[] = [
                    'match_confidence' => round($score, 1),
                    'match_status' => $matchStatus,
                    'explanation' => (string) (
                        $result['explanation'] ?? ''
                    ),
                    'criteria' => $criteria,

                    'lost_item' => [
                        'id' => $lostItem->id,
                        'name' => $lostItem->item_name,
                        'category' => $lostItem->category,
                        'brand' => $lostItem->brand,
                        'location' => $lostItem->last_seen_location,
                        'date' => $lostItem->date,
                        'description' => $lostItem->description,
                        'image_url' => $lostItem->image_url,
                        'status' => $lostItem->status,
                    ],

                    'found_item' => [
                        'id' => $foundItem->id,
                        'name' => $foundItem->item_name,
                        'category' => $foundItem->category,
                        'brand' => $foundItem->brand,
                        'location' => $foundItem->found_location,
                        'date' => $foundItem->date,
                        'description' => $foundItem->description,
                        'image_url' => $foundItem->image_url,
                        'status' => $foundItem->status,
                    ],
                ];

                Log::info('AI candidate comparison completed', [
                    'lost_item_id' => $lostItem->id,
                    'found_item_id' => $foundItem->id,
                    'match_confidence' => $score,
                    'match_status' => $matchStatus,
                ]);

            } catch (\Throwable $e) {
                $failedComparisons++;

                Log::error('AI candidate comparison failed', [
                    'lost_item_id' => $lostItem->id,
                    'found_item_id' => $foundItem->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Sort every successfully analyzed result by confidence.
        usort($matches, function ($a, $b) {
            return $b['match_confidence'] <=> $a['match_confidence'];
        });

        // Possible matches have a confidence score of at least 60%.
        $possibleMatches = array_values(array_filter(
            $matches,
            fn ($match) => $match['match_confidence'] >= 60
        ));

        Log::info('Automatic AI matching completed', [
            'lost_item_id' => $lostItem->id,
            'total_candidates' => $foundItems->count(),
            'successful_comparisons' => count($matches),
            'possible_matches' => count($possibleMatches),
            'failed_comparisons' => $failedComparisons,
        ]);

        return response()->json([
            'success' => true,

            'message' => count($possibleMatches) > 0
                ? 'AI comparison completed. Possible matches were found.'
                : 'AI comparison completed. No possible matches were found.',

            'lost_item' => [
                'id' => $lostItem->id,
                'name' => $lostItem->item_name,
                'category' => $lostItem->category,
                'brand' => $lostItem->brand,
                'location' => $lostItem->last_seen_location,
                'date' => $lostItem->date,
                'description' => $lostItem->description,
                'image_url' => $lostItem->image_url,
            ],

            'total_candidates' => $foundItems->count(),
            'successful_comparisons' => count($matches),
            'failed_comparisons' => $failedComparisons,

            'all_results' => $matches,
            'matches' => $possibleMatches,

            'notice' => 'AI results are estimates and do not prove ownership.',
        ], 200);
    }

    /**
     * REUSABLE GEMINI COMPARISON.
     */
    private function analyzePair(
        $lostItem,
        $foundItem,
        string $apiKey,
        string $model
    ): array {

        $parts = [];

        $parts[] = [
            'text' => $this->buildPrompt($lostItem, $foundItem),
        ];

        // LOST item image.
        if ($lostItem->image_url) {
            try {
                $parts[] = [
                    'text' => 'The following image is the LOST ITEM image.',
                ];

                $parts[] = $this->getImagePart(
                    $lostItem->image_url
                );

            } catch (\Throwable $e) {
                Log::warning('Lost item image skipped', [
                    'lost_item_id' => $lostItem->id,
                    'image_url' => $lostItem->image_url,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // FOUND item image.
        if ($foundItem->image_url) {
            try {
                $parts[] = [
                    'text' => 'The following image is the FOUND ITEM image.',
                ];

                $parts[] = $this->getImagePart(
                    $foundItem->image_url
                );

            } catch (\Throwable $e) {
                Log::warning('Found item image skipped', [
                    'found_item_id' => $foundItem->id,
                    'image_url' => $foundItem->image_url,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $response = Http::timeout(60)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
            ])
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [
                        [
                            'parts' => $parts,
                        ],
                    ],

                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                        'temperature' => 0.1,
                    ],
                ]
            );

        if (!$response->successful()) {
            Log::error('Gemini API request failed', [
                'status' => $response->status(),
                'response' => $response->body(),
                'lost_item_id' => $lostItem->id,
                'found_item_id' => $foundItem->id,
            ]);

            throw new \RuntimeException(
                'Gemini API error: HTTP ' . $response->status()
            );
        }

        $text = $response->json(
            'candidates.0.content.parts.0.text'
        );

        if (!is_string($text) || trim($text) === '') {
            Log::error('Gemini returned an empty response', [
                'response' => $response->json(),
                'lost_item_id' => $lostItem->id,
                'found_item_id' => $foundItem->id,
            ]);

            throw new \RuntimeException(
                'Gemini returned an empty result.'
            );
        }

        $result = json_decode($text, true);

        if (
            !is_array($result) ||
            !isset($result['match_confidence']) ||
            !is_numeric($result['match_confidence']) ||
            !isset($result['criteria']) ||
            !is_array($result['criteria'])
        ) {
            Log::error('Gemini returned invalid JSON analysis', [
                'response_text' => $text,
                'lost_item_id' => $lostItem->id,
                'found_item_id' => $foundItem->id,
            ]);

            throw new \RuntimeException(
                'Gemini returned an invalid analysis result.'
            );
        }

        return $result;
    }

    /**
     * GEMINI COMPARISON PROMPT.
     */
    private function buildPrompt($lost, $found): string
    {
        return 'You are an AI assistant for a university lost-and-found system.

Your task is to compare ONE LOST ITEM REPORT with ONE FOUND ITEM REPORT.

Analyze these four criteria:

1. Image Similarity:

Compare the visible object type, shape, design, logos, patterns and distinctive marks.
Do not claim image similarity when images are missing.

2. Color Similarity:

Compare the main colors and visible patterns.
Different colors should reduce similarity.

3. Place Similarity:

Compare the lost location with the found location.
Nearby or related campus locations may be compatible.
Do not automatically assume that different locations match.

4. Date Compatibility:

Compare the lost date with the found date.
A found item is normally found on or after the lost date.
Do not assume dates match if their formats are unclear.

IMPORTANT INSTRUCTIONS:

- Consider item name, category, brand, description, image, color, location and date.
- Similar item names alone do not prove that two reports refer to the same physical item.
- A missing image must not automatically mean that the items do not match.
- Missing evidence must not be treated as a positive match.
- Do not invent information.
- Give a reasonable similarity score based on the available evidence.
- Return only valid JSON.
- The overall match confidence must be between 0 and 100.
- Each criterion confidence must be between 0 and 1.
- These scores are estimates of similarity, not probabilities of ownership.

Return this exact JSON structure:

{
    "match_confidence": 0,
    "explanation": "Short explanation of the comparison",
    "criteria": [
        {
            "title": "Image Similarity",
            "description": "Explanation",
            "confidence": 0.0,
            "status": "match"
        },
        {
            "title": "Color",
            "description": "Explanation",
            "confidence": 0.0,
            "status": "match"
        },
        {
            "title": "Place",
            "description": "Explanation",
            "confidence": 0.0,
            "status": "unknown"
        },
        {
            "title": "Date",
            "description": "Explanation",
            "confidence": 0.0,
            "status": "match"
        }
    ]
}

LOST ITEM REPORT:

Name: ' . ($lost->item_name ?? 'Unknown') . '
Category: ' . ($lost->category ?? 'Unknown') . '
Brand: ' . ($lost->brand ?? 'Unknown') . '
Last seen location: ' . ($lost->last_seen_location ?? 'Unknown') . '
Lost date: ' . ($lost->date ?? 'Unknown') . '
Description: ' . ($lost->description ?? 'None') . '

FOUND ITEM REPORT:

Name: ' . ($found->item_name ?? 'Unknown') . '
Category: ' . ($found->category ?? 'Unknown') . '
Brand: ' . ($found->brand ?? 'Unknown') . '
Found location: ' . ($found->found_location ?? 'Unknown') . '
Found date: ' . ($found->date ?? 'Unknown') . '
Description: ' . ($found->description ?? 'None');
    }

    /**
     * RETRIEVE IMAGE AND CONVERT TO GEMINI INLINE DATA.
     */
    private function getImagePart(string $url): array
    {
        $parts = parse_url($url);

        if (
            !is_array($parts) ||
            strtolower($parts['scheme'] ?? '') !== 'https' ||
            empty($parts['host'])
        ) {
            throw new \RuntimeException(
                'Item images must use accessible HTTPS URLs.'
            );
        }

        $host = strtolower($parts['host']);

        if (
            $host === 'localhost' ||
            str_ends_with($host, '.local') ||
            filter_var($host, FILTER_VALIDATE_IP)
        ) {
            throw new \RuntimeException('Invalid image host.');
        }

        $image = Http::timeout(15)->get($url);

        if (!$image->successful()) {
            throw new \RuntimeException(
                'Unable to retrieve an item image.'
            );
        }

        $mime = strtolower(
            trim(
                explode(
                    ';',
                    $image->header('Content-Type') ?? ''
                )[0]
            )
        );

        if (!in_array($mime, [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true)) {
            throw new \RuntimeException(
                'Item images must be JPEG, PNG or WebP.'
            );
        }

        $bytes = $image->body();

        if (strlen($bytes) > 5 * 1024 * 1024) {
            throw new \RuntimeException(
                'Each item image must be 5 MB or smaller.'
            );
        }

        return [
            'inline_data' => [
                'mime_type' => $mime,
                'data' => base64_encode($bytes),
            ],
        ];
    }
}