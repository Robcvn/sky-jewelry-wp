/**
 * Grunt tasks.
 *
 * `npx grunt`       compiles assets/scss/main.scss to assets/css/main.css once.
 * `npx grunt watch` recompiles whenever a .scss file changes.
 */
const sass = require('sass');

module.exports = function (grunt) {
  grunt.initConfig({
    sass: {
      options: {
        implementation: sass, // Dart Sass
        style: 'compressed',
        sourceMap: false,
      },
      dist: {
        files: {
          'assets/css/main.css': 'assets/scss/main.scss',
        },
      },
    },

    watch: {
      scss: {
        files: ['assets/scss/**/*.scss'],
        tasks: ['sass'],
      },
    },
  });

  grunt.loadNpmTasks('grunt-sass');
  grunt.loadNpmTasks('grunt-contrib-watch');

  grunt.registerTask('default', ['sass']);
};
