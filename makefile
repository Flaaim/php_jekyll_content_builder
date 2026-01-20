init: jekyll-up
build: php-build jekyll-build


jekyll-up:
	cd ${PWD}/frontend && bundle exec jekyll serve

jekyll-build:
	cd ${PWD}/frontend && bundle exec jekyll build _config_dev.yml, _config.yml

php-build:
	cd ${PWD}/php && composer app build industrial.yaml && \
	composer app build energy.yaml

analyze:
	cd ${PWD}/php && composer psalm

test:
	cd ${PWD}/php && composer test
