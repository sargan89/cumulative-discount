Prostor Cumulative Discount

Installation:

1. Install the module Prostor_CumDiscount.

2. Set up Redis in the env.file.

3. Set up the module settings in the admin panel using the following path: Stores - Configuration - Sales - Prostor Cumulative Discount.

4. Emulated loyalty API response. Run the page:
your-site/prostor_cumdiscount/loyalty/cumulative?customer_id=1

5. Add 2 items to your cart, one of which has the "Promo Excluded" attribute enabled (promo_excluded=1).

6. Check the Prostor Cumulative Discount in the Summary section on the cart and checkout pages.


How to test:

I wrote a simple class to calculate the discount to make it easy to test.
app/code/Prostor/CumDiscount/Model/DiscountCalculator.php

Run the command in the root of the project to test:

```
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist app/code/Prostor/CumDiscount/Test/Unit/Model/DiscountCalculatorTest.php
```

```
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist app/code/Prostor/CumDiscount/Test/Unit/Model/ThresholdMappingTest.php
```



