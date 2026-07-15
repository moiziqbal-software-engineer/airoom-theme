const mix = require('laravel-mix');

mix.webpackConfig({
  module: {
    rules: [
      {
        test: /\.(js|jsx)$/,
        exclude: /node_modules/,
        use: {
          loader: 'babel-loader',
          options: {
            presets: ['@babel/preset-react', '@babel/preset-env'],
          },
        },
      },
    ],
  },
});

mix
  // Set public path and correct root for asset URLs in compiled CSS
  .setPublicPath('resources/dist')
  .setResourceRoot('/wp-content/themes/airoom/resources/dist/')

  // Compile LESS files
  .less('resources/assets/styles/admin/admin.less', 'css/admin.css', {
    lessOptions: {
      javascriptEnabled: true,
    },
  })
  .less('resources/assets/styles/main.less', 'css/main.css', {
    lessOptions: {
      javascriptEnabled: true,
    },
  })

  // Compile JS files
  .js('resources/assets/js/admin/admin.js', 'js/admin.js')
  .js('resources/assets/js/main.js', 'js/main.js')
  .js('resources/assets/js/home-map.js', 'js/home-map.js')
  .js('resources/assets/js/testimonials.js', 'js/testimonials.js')
  .js('resources/assets/js/mobile-navigation.js', 'js/mobile-navigation.js')
  .js('resources/assets/js/full-width-carousel.js', 'js/full-width-carousel.js')
  .js('resources/assets/js/full-width-carousel-home.js', 'js/full-width-carousel-home.js')
  .js('resources/assets/js/fields-of-work-carousel.js', 'js/fields-of-work-carousel.js')
  .js('resources/assets/js/main/globals/airoom-get-location.js', 'js/main/globals/airoom-get-location.js')
  .react()

  // Copy fonts to public path so URLs in CSS work
  .copyDirectory('resources/assets/fonts', 'resources/dist/fonts')

  // Enable versioning for cache-busting
  .version(['js/main.js', 'css/main.css'])

  // Live reload in dev
  .browserSync({
    proxy: 'localhost',
    files: [
      './app/*',
      'resources/dist/*',
      'resources/views/*',
    ],
  });