init: jekyll-up

jekyll-up:
	cd ${PWD}/jekyll && bundle exec jekyll serve

jekyll-build:
	cd ${PWD}/jekyll && bundle exec jekyll build _config_dev.yml, _config.yml
