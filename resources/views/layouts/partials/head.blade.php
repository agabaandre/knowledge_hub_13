<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '{{ $hubConfig['primary_color'] ?? config('hub.primary_color') }}',
                    secondary: '{{ $hubConfig['secondary_color'] ?? config('hub.secondary_color') }}',
                }
            }
        }
    }
</script>
<style>[v-cloak]{display:none}</style>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>body{font-family:Inter,system-ui,sans-serif}</style>
