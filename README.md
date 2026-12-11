## Installation
```
Requires PHP 8.1+.
```
```
composer install
```
## Functionality Testing
```
php index.php      # document is valid
php index.php 2    # document is not valid
php index.php 3    # errors in configuration
```
## Tests
```
vendor/bin/phpunit tests
vendor/bin/phpstan analyse src --level=max
```
## Brief design reasoning
I've used interfaces for the validation service because, in this case, if I want to add a new validation, I won't need
to change something in the existing ones. And if I need to add a new one, I need to add a new record in my enum
ValidatorNames to create the relation.

I used a factory to collect the necessary validators (based on rules) in one place. After that, each of them can go
through validation in a separate service, because it has to be split to make it easier to deal with and to collect all
errors in one place. After that, I pass those errors to the final service, where it is decided whether the document is
valid or not (for me, it's more logical to keep it together with all errors).

### Trade-offs
- A tenant without rules is marked as success.
- An unknown rule throws an error with the wrong name; the same applies to validator names. 
- The search for prohibited words in the text is very simple and doesn't cover a lot of cases.
- Tenant data is hardcoded.

