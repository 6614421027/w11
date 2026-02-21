<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roman History Timeline</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: { colors: { 'roman-red': '#8B0000', 'roman-gold': '#D4AF37', 'roman-bg': '#F9F6EE' } }
            }
        }
    </script>
</head>
<body class="bg-roman-bg text-gray-800 antialiased">

    <header class="bg-roman-red text-roman-gold text-center py-10 border-b-4 border-roman-gold">
        <h1 class="text-3xl md:text-5xl font-serif font-bold tracking-widest uppercase mb-2">SPQR</h1>
        <h2 class="text-xl md:text-2xl font-serif mb-2 text-white">Roman History Archive</h2>
    </header>

    <div class="max-w-4xl mx-auto py-12 px-4 relative">
        <div class="absolute left-[34px] md:left-[44px] top-12 bottom-12 w-1 bg-roman-red rounded"></div>
        
        <div class="relative">
            @foreach($events as $event)
                <div class="group relative bg-white rounded-xl shadow-md p-6 ml-12 md:ml-16 mb-8 border-l-4 border-roman-gold">
                    
                    <div class="absolute -left-[45px] md:-left-[55px] top-6 w-5 h-5 bg-roman-gold border-4 border-roman-red rounded-full z-10"></div>
                    
                    <div class="inline-block bg-roman-red text-white text-xs px-2 py-1 rounded mb-3">
                        {{ $event->era->name ?? 'ไม่ระบุยุคสมัย' }}
                    </div>
                    
                    <div class="font-bold text-roman-red text-2xl mb-1">
                        {{ $event->start_year < 0 ? abs($event->start_year) . ' BC' : $event->start_year . ' AD' }}
                    </div>
                    
                    <h3 class="text-xl font-serif font-bold text-gray-800 mb-3">{{ $event->title }}</h3>
                    
                    <p class="text-gray-600 text-sm border-t pt-2 mt-2">
                        📍 สถานที่: {{ $event->location ?? 'ไม่ระบุ' }} <br>
                        👥 บุคคลสำคัญ: {{ $event->key_figures ?? 'ไม่ระบุ' }} <br><br>
                        {{ $event->description }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>