@php
    $tawkWidgetSrc = $tawkWidgetSrc ?? '68cae78c4318b419244f3468/1j5p8s04t';
@endphp

<script>
    window.Tawk_API = window.Tawk_API || {};
    window.Tawk_API.customStyle = {
        zIndex: 9998,
        visibility: {
            desktop: { position: 'br', xOffset: 16, yOffset: 20 },
            mobile: { position: 'br', xOffset: 12, yOffset: 16 },
        },
    };

    (function () {
        function themeColors() {
            var root = document.documentElement;
            var primary = getComputedStyle(root).getPropertyValue('--color-primary').trim() || '#0ea5e9';
            var hover = getComputedStyle(root).getPropertyValue('--color-primary-hover').trim() || '#0284c7';
            return { primary: primary, hover: hover };
        }

        function themeCss(colors) {
            return ''
                + ':root{'
                + '--tawk-header-background-color:' + colors.primary + ' !important;'
                + '--tawk-header-background-color-alpha:' + colors.primary + '80 !important;'
                + '--tawk-header-text-color:#ffffff !important;'
                + '}'
                + '.tawk-custom-color{background:' + colors.primary + ' !important;background-color:' + colors.primary + ' !important;}'
                + '.tawk-custom-border-color{border-color:' + colors.primary + ' !important;}'
                + '.tawk-agent-chat-bubble,.tawk-agent-chat-bubble-dots{background:' + colors.hover + ' !important;color:#ffffff !important;}'
                + '.tawk-agent-chat-bubble .tawk-timeago{color:#ffffff !important;}'
                + '.tawk-button.tawk-button-small{color:' + colors.hover + ' !important;border-color:' + colors.primary + ' !important;}'
                + '.tawk-toolbar,.tawk-overlay-header{color:#ffffff !important;}';
        }

        function paintFrame(frame) {
            var doc;
            try {
                doc = frame.contentDocument;
            } catch (error) {
                return;
            }
            if (!doc || !doc.documentElement) {
                return;
            }

            var colors = themeColors();
            var style = doc.getElementById('cch-tawk-theme');
            if (!style) {
                style = doc.createElement('style');
                style.id = 'cch-tawk-theme';
                (doc.head || doc.documentElement).appendChild(style);
            }
            style.textContent = themeCss(colors);
        }

        function paintAll() {
            document.querySelectorAll('iframe').forEach(paintFrame);
        }

        window.Tawk_API.onLoad = function () {
            paintAll();
            var passes = 0;
            var timer = window.setInterval(function () {
                paintAll();
                passes += 1;
                if (passes > 24) {
                    window.clearInterval(timer);
                }
            }, 500);
        };

        var observer = new MutationObserver(paintAll);
        observer.observe(document.documentElement, { childList: true, subtree: true });

        window.Tawk_LoadStart = new Date();
    })();
</script>
<script type="text/javascript">
    (function () {
        var s1 = document.createElement('script');
        var s0 = document.getElementsByTagName('script')[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/{{ $tawkWidgetSrc }}';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
</script>
