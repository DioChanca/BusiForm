<!--

      /\       \\       //       /\
     /  \       \\_____//       /  \
    /    \     /  o   o  \     /    \
   /      \   (    ' '    )   /      \
  /   /\   \   \ vVvVvVv /   /   /\   \
 /   /  \   \   \_______/   /   /  \   \
/___/    \   \   | === |   /   /    \___\
          \   \_/ ===== \_/   /
           \___/ ======= \___/
              |   Diogo   |
              |  Chança   |
             /|  =======  |\
            / |   =====   | \
           (  /\_________/\  )
           /_/_/_)     (_\_\_\
-->
<link rel="icon" href="{{ $site['icone'] ? route('site.marca', ['tipo' => 'icone', 'v' => md5($site['icone'])]) : asset('icone.ico') }}">
@if ($site['cor'])
<style>
    :root {
        --color-teal-50: color-mix(in srgb, {{ $site['cor'] }} 7%, white);
        --color-teal-100: color-mix(in srgb, {{ $site['cor'] }} 15%, white);
        --color-teal-200: color-mix(in srgb, {{ $site['cor'] }} 30%, white);
        --color-teal-300: color-mix(in srgb, {{ $site['cor'] }} 50%, white);
        --color-teal-600: color-mix(in srgb, {{ $site['cor'] }} 85%, white);
        --color-teal-700: {{ $site['cor'] }};
        --color-teal-800: color-mix(in srgb, {{ $site['cor'] }} 80%, black);
        --color-teal-900: color-mix(in srgb, {{ $site['cor'] }} 60%, black);
    }
</style>
@endif
<!-- 
aa
-->