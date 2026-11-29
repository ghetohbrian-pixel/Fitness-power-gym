FITNESS POWER GYM - LOCAL SETUP

REQUIREMENTS
- XAMPP with Apache and MySQL
- A modern browser such as Chrome

INSTALL
1. Extract the fitness_power_gym folder into C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Visit http://localhost/phpmyadmin
4. Select the Import tab, choose database.sql from this folder, then click Import/Go.
5. Visit http://localhost/fitness_power_gym/

CREATE AN ADMIN ACCOUNT
1. Register a normal account on the website.
2. Open phpMyAdmin and select the fitness_power_gym database.
3. Open the SQL tab and run this command, replacing the email with the address you registered:
   UPDATE members SET role = 'admin' WHERE email = 'your-email@example.com';
4. Log out and log in again so the admin role is refreshed in your session.
5. Open http://localhost/fitness_power_gym/admin/dashboard.php

IMPORTANT
- Change the sample gym contact details and sample membership prices before using the site.
- Add your own image files to the images folder. Use these exact names:
  gym.jpg, weights.jpg, cardio.jpg, group.jpg
  (The starter homepage uses gym.jpg as its hero background.)
- The current project saves registration details and contact messages in MySQL.
- Membership selection is not payment processing. No M-Pesa or card payment integration is included.
- This is a learning/local starter project. Before publishing online, configure HTTPS,
  database credentials, backups, email delivery, privacy/consent notices, and stronger
  production security controls.
- If your MySQL root account has a password, update $dbpass in db.php.
