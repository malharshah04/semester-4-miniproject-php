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

## Credits

Based on the car rental project by Varshith V Hegde, used under the MIT License, see `LICENSE`.

---

<p align="center">Made with love ❤️ by <a href="https://github.com/malharshah04">Malhar Shah</a></p>
