<p align="center"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg"></p>
<p align="center">Shopping Cart Solution - Laravel and Bootstrap</p>

## Bootsrap Responsive Online Shop with beautiful metro style administration!

Current versions
* Laravel Framework 13 (https://laravel.com/)
* Bootstrap v3.3.7 (http://getbootstrap.com)

## Donate
If this project help you reduce time to develop, you can give me a cup of coffee to continue its development :)
[![Donate](https://www.paypalobjects.com/en_US/i/btn/btn_donateCC_LG.gif)](https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=YX2JXRBLWRXPA)

## See also
<table>
<tbody>
<tr>
<td width="96" align="center"><a href="https://github.com/dbdron-app/dbdron"><img src="https://raw.githubusercontent.com/dbdron-app/dbdron/main/assets/icon.png" width="72" alt="DBDron app icon"></a></td>
<td><a href="https://github.com/dbdron-app/dbdron"><b>DBDron: free database client for Mac</b></a><br>
Open your shop's MySQL database in a fast, native app. Browse tables, edit rows and write SQL with autocomplete. Works with PostgreSQL, SQLite, Redis, MongoDB and more, too.<br>
<a href="https://github.com/dbdron-app/dbdron#install-dbdron-on-your-mac"><b>Download for macOS</b></a></td>
</tr>
</tbody>
<tbody>
<tr>
<td width="96" align="center"><a href="https://wordpress.org/plugins/kirilkirkov-pdf-invoice-manager/"><img src="https://ps.w.org/kirilkirkov-pdf-invoice-manager/assets/icon-256x256.png" width="58" alt="Invoct plugin icon"></a></td>
<td><a href="https://wordpress.org/plugins/kirilkirkov-pdf-invoice-manager/" title="Invoct - Electronic invoicing and warehouse management plugin which allows you to issue, send and download invoices as pdf file"><b>Invoct - WordPress PDF Invoices Plugin</b></a><br>
Create, Send, Manage and Download as PDF or CSV Invoices in Multiple Templates<br>
<a href="https://wordpress.org/plugins/kirilkirkov-pdf-invoice-manager/"><b>Download from WordPress.org</b></a></td>
</tr>
</tbody>
</table>

## We support following features
1. Bootstrap responsive
2. Blade template usage
3. Multi Language (administration and public page) 
4. Products with tree structure categories and tags

### Server Requirements
PHP 8.3 - 8.6

## Installation in 6 easy steps
1. composer install
2. Copy env.example to .env and change your - DB Credentials, APP_URL and MAIL settings.
3. php artisan key:generate
4. php artisan migrate
5. php artisan db:seed
6. php artisan storage:link

## Upgrading a shop from the Laravel 7 version
1. Make a backup of the database, .env and storage/app/public
2. Get the new files and run composer install (PHP 8.3 or newer)
3. php artisan key:generate - env.example used to come with a ready APP_KEY that is the same for everyone, so create your own. You will have to log in again.
4. php artisan migrate --path=database/migrations/2026_12_25_000000_widen_order_columns.php - the only change in the database, needed for orders with 5 or more different products and for longer city names
5. php artisan optimize:clear

## Login to administration
http://yourdomain.com/admin
* Email: admin@example.com, or ADMIN_EMAIL from your .env
* Pass: shown in the console after php artisan db:seed, or ADMIN_PASSWORD from your .env

## Screenshots Of Admin Panel
![Laravel Administration Ecommerce](https://raw.githubusercontent.com/kirilkirkov/Shopping-Cart-Solution-Laravel/master/github/fullsize_admin.jpg "Laravel Administration Ecommerce")
![Laravel Administration Ecommerce Publish Product](https://raw.githubusercontent.com/kirilkirkov/Shopping-Cart-Solution-Laravel/master/github/publish-product.png "Laravel Administration Ecommerce Publish Product")
![Laravel Mobile Administration Ecommerce](https://raw.githubusercontent.com/kirilkirkov/Shopping-Cart-Solution-Laravel/master/github/mobile_admin.jpg "Laravel Mobile Administration Ecommerce")

## Screenshot Of Public Page
![Laravel Shopping Card - Ecommerce](https://raw.githubusercontent.com/kirilkirkov/Shopping-Cart-Solution-Laravel/master/github/desctop-public.jpg "Laravel Shopping Card - Ecommerce")
![Laravel Mobile Ecommerce](https://raw.githubusercontent.com/kirilkirkov/Shopping-Cart-Solution-Laravel/master/github/mobile-public.jpg "Laravel Mobile Ecommerce")
