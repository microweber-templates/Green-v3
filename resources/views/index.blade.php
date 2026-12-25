<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html prefix="og: http://ogp.me/ns#" {!! lang_attributes() !!}>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>

    <title>{content_meta_title}</title>
    <meta property="og:title" content="{content_meta_title}"/>
    <meta name="keywords" content="{content_meta_keywords}"/>
    <meta name="description" content="{content_meta_description}"/>
    <meta property="og:type" content="{og_type}"/>
    <meta property="og:url" content="{content_url}"/>
    <meta property="og:image" content="{content_image}"/>
    <meta property="og:description" content="{og_description}"/>
    <meta property="og:site_name" content="{og_site_name}"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/green.css') }}?v=green1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Green">

    <header class="green-header">
        <div class="navigation-holder">
            <module type="layouts" template="menus/skin-1" template-filter="menus" id="header-layout"/>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">
            <module type="layouts" template="header/skin-1"/>
            <module type="layouts" template="features/skin-2"/>
            <module type="layouts" template="videos/skin-1"/>
            <module type="layouts" template="gallery/skin-3"/>
            <module type="layouts" template="content/skin-2"/>
            <module type="layouts" template="blog/skin-1"/>
            <module type="layouts" template="testimonials/skin-3"/>
        </div>
    </main>

    <footer class="green-footer">
        <module type="layouts" template="footers/skin-19" template-filter="footers" id="footer-layout"/>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i></button>

    <script>
        (function () {
            var toTop = document.getElementById('to-top');
            if (!toTop) return;
            function update() {
                toTop.style.display = window.scrollY > 300 ? 'block' : 'none';
            }
            update();
            window.addEventListener('scroll', update, { passive: true });
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        })();
    </script>

</body>
</html>
