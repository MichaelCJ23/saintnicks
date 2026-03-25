var gulp = require("gulp");
const sass = require('gulp-sass')(require('sass'));
var sassGlob = require('gulp-sass-glob');
var autoprefixer = require("gulp-autoprefixer");
var babel = require("gulp-babel");
const gulpESLintNew = require('gulp-eslint-new');
var gulpIf = require("gulp-if");
var uglify = require("gulp-uglify");
var concat = require("gulp-concat");

// CSS task
gulp.task("css", function () {
  return gulp
    .src("src/scss/style.scss")
    .pipe(sassGlob())
    .pipe(sass({ outputStyle: "compressed" }).on("error", sass.logError))
    .pipe(
      autoprefixer({
        cascade: false,
      })
    )
    .pipe(gulp.dest("./"));
});

// JS task (excluding libs)
gulp.task("js", function () {
  return gulp
    .src([
      "src/js/**/*.js",
      "!src/js/libs/**/*.js",
    ])
    .pipe(
      babel({
        presets: ["@babel/preset-env"],
      })
    )
    .pipe(uglify())
    .pipe(concat("scripts.min.js"))
    .pipe(gulp.dest("js/"));
});

// Copy libs task
gulp.task("libs", function () {
  return gulp
    .src("src/js/libs/**/*")
    .pipe(gulp.dest("js/")); // copies libs into the root js folder
});

// ESLint task (ignores libs)
gulp.task("eslint", function () {
  return gulp
    .src([
      'src/js/**/*.js',
      '!src/js/libs/**/*.js', // ignore libs
    ])
    .pipe(gulpESLintNew({ fix: true }))
    .pipe(gulpESLintNew.fix())
    .pipe(gulpESLintNew.format())
    .pipe(gulpESLintNew.failAfterError());
});

// Default watch task
gulp.task("default", function () {
  gulp.watch('src/js/**/*.js', gulp.series('eslint'));
  gulp.watch("src/js/**/*.js", gulp.series("js"));
  gulp.watch("src/js/libs/**/*", gulp.series("libs"));
  gulp.watch("src/scss/**/*.scss", gulp.series("css"));
});
