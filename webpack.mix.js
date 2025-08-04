const mix = require('laravel-mix');
const tailwindcss = require('tailwindcss');


mix  .js("resources/js/app.js", "public/js")  
    .postCss("resources/css/app.css", "public/css", [    
        require("@tailwindcss/postcss"),  ]);

// mix.js('resources/js/app.js', 'public/js')
//    .css('resources/css/app.css', 'public/css')
//    .postCss('resources/css/app.css', 'public/css', [
//        tailwindcss,
//    ])
//    .version();