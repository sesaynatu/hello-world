# SDC310L – PHP Online Shopping Cart

**Student:** Taphanatu Sesay  
**University:** ECPI University  
**Course:** SDC310L – Server-Side Scripting with PHP

## Project Summary

For my SDC310L course project, I developed an online shopping cart application using PHP and MySQL. The application allows customers to browse products, add items to their shopping cart, update quantities, remove products, and view their order totals.

I organized the application using the Model-View-Controller (MVC) architecture to separate the database operations, application logic, and user interface.

## Technologies Used

- PHP
- MySQL
- HTML and CSS
- PDO for database connectivity
- XAMPP
- Visual Studio Code
- GitHub

## Application Features

- Display products retrieved from the MySQL database.
- Add multiple products to the shopping cart.
- Update product quantities and remove items.
- Calculate the shopping cart subtotal.
- Calculate 5% tax and 10% shipping.
- Display the final order total.
- Validate product quantities.
- Complete a demonstration checkout without processing payments.

## MVC Architecture

**Models:** Handle product information and shopping cart database operations.

**Views:** Display the product catalog and shopping cart pages.

**Controller:** Processes customer actions and connects the Models with the Views.

## Testing Results

I tested the application by adding multiple products, updating quantities, removing items, and checking the calculations.

For example, two Handbags and one pair of Shoes produced a subtotal of $90.00, tax of $4.50, shipping of $9.00, and an order total of $103.50.

I also confirmed that the browser rejects quantities greater than 999 and that completing demo checkout clears the shopping cart.

## How to Run the Application

1. Install and start Apache and MySQL using XAMPP.
2. Place the project folder inside `C:\xampp\htdocs`.
3. Import `sdc310l_shopping_cart.sql` into MySQL using phpMyAdmin.
4. Configure the local database connection in `db.php`.
5. Open `http://localhost/sdc310L_shopping_cart/index.php` in a browser.

## Conclusion

This project helped me strengthen my understanding of PHP, MySQL, MVC architecture, database operations, and application testing. I also gained more experience identifying errors, troubleshooting code, and organizing my project using GitHub.
