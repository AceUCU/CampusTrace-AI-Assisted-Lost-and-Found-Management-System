<script>
    const studentUserId = @json(auth()->id());
    const heartbeatUrl = @json(url('/api/user/heartbeat'));

    async function sendStudentHeartbeat() {
        if (!studentUserId) return;

        try {
            await fetch(heartbeatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    user_id: studentUserId
                })
            });
        } catch (error) {
            console.error('Student heartbeat failed:', error);
        }
    }

    // Send heartbeat immediately when the student opens a web page.
    sendStudentHeartbeat();

    // Send another heartbeat every 60 seconds.
    setInterval(sendStudentHeartbeat, 60000);
</script>
