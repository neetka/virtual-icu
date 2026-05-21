<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Virtual ICU Visit - Video Call</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 min-h-screen">
    <!-- Top Bar -->
    <div class="bg-gray-800 border-b border-gray-700 px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-heartbeat text-white text-sm"></i>
            </div>
            <span class="text-white font-semibold">Virtual ICU Visit</span>
            <span class="flex items-center gap-1.5 text-emerald-400 text-sm"><span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>Connected</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-gray-400 text-sm hidden sm:inline">Room: {{ $room->room_name }}</span>
            @if(auth()->user()->isFamily())
                <a href="{{ route('dashboard') }}" class="text-red-400 hover:text-red-300 transition-colors font-medium text-sm inline-flex items-center gap-1">
                    <i class="fas fa-phone-slash"></i> Leave
                </a>
            @else
                <form id="end-call-form" method="POST" action="{{ route('video.end', $room->id) }}">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 transition-colors font-medium text-sm inline-flex items-center gap-1">
                        <i class="fas fa-phone-slash"></i> Leave & End
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Video Container -->
    <div id="jitsi-container" class="w-full" style="height: calc(100vh - 56px);"></div>

    <script src="https://meet.jit.si/external_api.js"></script>
    <script>
        const domain = 'meet.jit.si';
        const options = {
            roomName: '{{ $room->room_name }}',
            width: '100%',
            height: '100%',
            parentNode: document.getElementById('jitsi-container'),
            userInfo: {
                displayName: '{{ $user->name }}',
                email: '{{ $user->email }}'
            },
            configOverwrite: {
                startWithAudioMuted: false,
                startWithVideoMuted: false,
                prejoinPageEnabled: false,
                disableDeepLinking: true,
            },
            interfaceConfigOverwrite: {
                SHOW_JITSI_WATERMARK: false,
                SHOW_WATERMARK_FOR_GUESTS: false,
                TOOLBAR_BUTTONS: [
                    'microphone', 'camera', 'desktop', 'fullscreen',
                    'chat', 'raisehand', 'tileview', 'hangup'
                ],
            }
        };
        const api = new JitsiMeetExternalAPI(domain, options);
        const csrfToken = '{{ csrf_token() }}';
        const endCallUrl = '{{ route('video.end', $room->id) }}';

        function endVideoCall() {
            return fetch(endCallUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: new URLSearchParams({ _token: csrfToken }),
            });
        }

        api.addEventListener('readyToClose', () => {
            @if(auth()->user()->isFamily())
                window.location.href = '{{ route("dashboard") }}';
            @else
                endVideoCall().finally(() => {
                    window.location.href = '{{ route("dashboard") }}';
                });
            @endif
        });
    </script>
</body>
</html>
