# Car Rental Website

A car rental website in PHP and MySQL. Customers sign up, pick a car, book it and go through a demo payment. Admins manage cars, users and bookings.

## How it works

```mermaid
flowchart TD
    U[Customer] --> R[Register or log in]
    R --> C[See the cars]
    C --> B[Book a car]
    B --> P[Demo payment]
    P --> S[Check booking status]
    A[Admin] --> L[Admin login]
    L --> V[Add or remove cars]
    L --> K[Approve bookings and returns]
    L --> F[Read feedback]
    R --> DB[(MySQL: carproject)]
    B --> DB
    P --> DB
    V --> DB
    K --> DB
```

## Libraries

- PHP with the `mysqli` extension, which comes with XAMPP
- Bootstrap, included in the `feedback/css` folder

There is nothing to install with a package manager.

## Start the project

1. Install [XAMPP](https://www.apachefriends.org) and start **Apache** and **MySQL**.
2. Put the code in XAMPP's `htdocs` folder:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/malharshah04/semester-4-miniproject-php.git
   cd semester-4-miniproject-php
   ```

3. Create the database:
   1. Open http://localhost/phpmyadmin.
   2. Select **New**, enter the name `carproject` and press **Create**.
   3. Open **Import**, choose `database/carproject.sql` and run it.
4. Open http://localhost/semester-4-miniproject-php.

If your MySQL login isn't `root` with no password, change it in `connection.php`.

| Login | ID | Password |
| :-- | :-- | :-- |
| Customer | `demo@example.com` | `demo1234` |
| Admin | `ADMIN` | `ADMIN` |

## Database

```mermaid
erDiagram
    USERS ||--o{ BOOKING : makes
    CARS ||--o{ BOOKING : "is booked in"
    BOOKING ||--o| PAYMENT : "paid by"
    USERS ||--o{ FEEDBACK : writes
    USERS {
        varchar EMAIL PK
        varchar FNAME
        varchar LNAME
        varchar LIC_NUM
        bigint PHONE_NUMBER
    }
    CARS {
        int CAR_ID PK
        varchar CAR_NAME
        varchar FUEL_TYPE
        int CAPACITY
        int PRICE
        varchar AVAILABLE
    }
    BOOKING {
        int BOOK_ID PK
        int CAR_ID
        varchar EMAIL
        date BOOK_DATE
        int DURATION
        varchar BOOK_STATUS
    }
    PAYMENT {
        int PAY_ID PK
        int BOOK_ID
        int PRICE
    }
    FEEDBACK {
        int FED_ID PK
        varchar EMAIL
        text COMMENT
    }
```

This is a learning project. The payment page saves what you type, so never enter a real card. Don't put the site online without stronger security.

### Where each value goes

The database login is on one line of `connection.php`:

```php
$con = mysqli_connect('localhost','root','','carproject');
```

The four values are the server, the MySQL user, the MySQL password and the database name. The defaults work with a new XAMPP install.

### Full schema

These are all the tables. You don't need to paste this anywhere, because `database/carproject.sql` creates them for you.

<details>
<summary>Show the SQL</summary>

```sql
CREATE TABLE `admin` (
  `ADMIN_ID` varchar(255) NOT NULL,
  `ADMIN_PASSWORD` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `booking` (
  `BOOK_ID` int(11) NOT NULL,
  `CAR_ID` int(11) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `BOOK_PLACE` varchar(255) NOT NULL,
  `BOOK_DATE` date NOT NULL,
  `DURATION` int(11) NOT NULL,
  `PHONE_NUMBER` bigint(20) NOT NULL,
  `DESTINATION` varchar(255) NOT NULL,
  `RETURN_DATE` date NOT NULL,
  `PRICE` int(11) NOT NULL,
  `BOOK_STATUS` varchar(255) NOT NULL DEFAULT 'UNDER PROCESSING'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `cars` (
  `CAR_ID` int(11) NOT NULL,
  `CAR_NAME` varchar(255) NOT NULL,
  `FUEL_TYPE` varchar(255) NOT NULL,
  `CAPACITY` int(11) NOT NULL,
  `PRICE` int(11) NOT NULL,
  `CAR_IMG` varchar(255) NOT NULL,
  `AVAILABLE` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `feedback` (
  `FED_ID` int(11) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `COMMENT` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `payment` (
  `PAY_ID` int(11) NOT NULL,
  `BOOK_ID` int(11) NOT NULL,
  `CARD_NO` varchar(255) NOT NULL,
  `EXP_DATE` varchar(255) NOT NULL,
  `CVV` int(11) NOT NULL,
  `PRICE` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `users` (
  `FNAME` varchar(255) NOT NULL,
  `LNAME` varchar(255) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `LIC_NUM` varchar(255) NOT NULL,
  `PHONE_NUMBER` bigint(11) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `GENDER` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`CAR_ID`) REFERENCES `cars` (`CAR_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`EMAIL`) REFERENCES `users` (`EMAIL`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `feedback`
  ADD CONSTRAINT `TEST` FOREIGN KEY (`EMAIL`) REFERENCES `users` (`EMAIL`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`BOOK_ID`) REFERENCES `booking` (`BOOK_ID`) ON DELETE CASCADE ON UPDATE CASCADE;
```

</details>

## Credits

Based on the car rental project by Varshith V Hegde, used under the MIT License, see `LICENSE`.

---

<p align="center">Made with love ❤️ by <a href="https://github.com/malharshah04">Malhar Shah</a></p>
