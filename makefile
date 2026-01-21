
build:
	composer app build $(file)

analyze:
	composer psalm

test:
	composer test
