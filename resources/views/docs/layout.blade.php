<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <title>API Reference</title>
        <?php //echo View::forge("favicons");?>

        <link rel="stylesheet" href="https://use.typekit.net/quc3zny.css">
		<?php echo HTML::style('css/api_docs/css/fonts.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
		<?php echo HTML::style('css/api_docs/css/custom.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
		<?php echo HTML::script('js/jquery-1.11.2.min.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
    </head>

    <body class="docs-layout">
        <div class="menu-bar">
            {{ HTML::image(config('app.docs_logo', 'https://dummyimage.com/160x40'), null, array('class' => 'logo'), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) }}

            <div class="menu-buttons">
                <a href="#">Contact</a>

                @if (session('docs_access'))
                <a href="{{ route('docs_api_logout') }}" class="signin">Logout</a>
                @endif
            </div>
        </div>
        <div class="main-wrapper">
            @if (session('docs_access'))
                <iframe src="{{ route('docs_content_version', ['version' => $version]) }}" id="docs-iframe" class="docs-iframe" frameborder="0"></iframe>
            @else
                @include('docs/login')
            @endif
        </div>

        <script>
			@if (session('docs_access'))
            $(function () {
				$('#docs-iframe').bind('load', function(){
					var url = '{{ route('docs_content_version', ['version' => $version]) }}' + window.location.hash;
					iframe = document.getElementById('docs-iframe');
					iframe.contentDocument.location.hash = window.location.hash;
				});
			})

			window.addEventListener("hashchange", function() {
				iframe = document.getElementById('docs-iframe');
				iframe.contentDocument.location.hash = window.location.hash;
            });

			var iframe = document.getElementById('docs-iframe');
			iframe.contentWindow.addEventListener('scroll', function(event) {
				if (window.location.hash != event.target.location.hash) {
					var hash = event.target.location.hash
					window.history.pushState({}, document.title, hash);
				}
			}, false);
			@endif
        </script>
    </body>
</html>
