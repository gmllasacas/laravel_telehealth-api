@if (session('docs_access'))
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <title>API Reference</title>
        <?php //echo View::forge("favicons");?>

        <link rel="stylesheet" href="https://use.typekit.net/quc3zny.css">
        <?php echo HTML::style('css/api_docs/css/screen.css', array('media' => 'screen'), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php //echo HTML::style('css/api_docs/css/print.css', array('media' => 'print'), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::style('css/api_docs/css/highlight/railscasts.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
		<?php echo HTML::style('css/api_docs/css/fonts.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::style('css/api_docs/css/custom.css', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::script('js/api_docs/highlight.pack.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::script('js/jquery-1.11.2.min.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::script('js/api_docs/all.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>
        <?php echo HTML::script('js/api_docs/app.js', array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) ?>

        <script>
        $(function() {
            setupLanguages(["curl"]);

            $('code.highlight').each(function(i, block) {
                hljs.highlightBlock(block);
            });
        });
        </script>
    </head>

    <body class="index">
        <div class="tocify-wrapper">
            <a href="/"><?php //echo HTML::image('img/projectavatar.png', null, array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure()))?></a>
            <div class="search">
				{{ HTML::image('https://dummyimage.com/24x24', null, array(), (Request::server('HTTP_X_FORWARDED_PROTO') == 'https' || Request::secure())) }}
                <input type="text" class="search" id="input-search" placeholder="Search">
            </div>
            <ul class="search-results"></ul>
            <div id="toc">
            </div>
        </div>
        <div class="page-wrapper">
            <div class="dark-box"></div>
            <div class="content">
                @include('docs/intro')
                @include('docs/auth', ['version' => $version])

                @if (env('ADMIN_DOCS') || (config('app.admin_docs_host') && request()->getHost() === config('app.admin_docs_host')))
                    @include('docs/original')
                @elseif(session('docs_sales_access'))
                    @include('docs/metrics', ['version' => $version])
                @elseif(session('docs_pharmacy_access'))
                    @include('docs/'.$version.'/audit_logs')
                @else
                    @foreach ($views as $view)
                        @include('docs/'.$view, ['version' => $version])
                    @endforeach
                @endif;

                @include('docs/api_errors')
            </div>
        </div>
    </body>
</html>
@endif
