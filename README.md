🎓 OMR Quiz Management System
A web-based Online Quiz/Examination system with Student and Admin portals built using PHP and MySQL.
Show Image
Show Image
Show Image
✨ Features
Student Portal

✅ User Registration with validation
✅ Secure Login System
✅ Interactive Quiz Interface
✅ 15-second timer per question
✅ Instant score calculation
✅ Visual feedback for correct/incorrect answers
✅ Automatic result submission to database
✅ Quiz replay option

Admin Panel

✅ Admin Dashboard with statistics
✅ View all registered students
✅ Track quiz results and scores
✅ Search and filter functionality
✅ Performance analytics
✅ Export-ready data tables

🚀 Quick Start
Prerequisites

XAMPP/WAMP/LAMP Server
PHP 7.4 or higher
MySQL 5.7 or higher
Web browser

Installation Steps
1. Download the Project
bashgit clone https://github.com/Asishk9178/omr.git
cd omr
2. Setup Database

Open phpMyAdmin (http://localhost/phpmyadmin)
Create a new database named useraccounts
Import the SQL files in this order:

First: useraccounts.sql
Second: upgrade.sql



3. Configure Database Connection
Edit config.php with your database credentials:
php$db_user = "root";           // Your MySQL username
$db_pass = "";               // Your MySQL password (usually empty for localhost)
$db_name = "useraccounts";   // Database name
4. Start the Application

Copy the project folder to your web server directory:

XAMPP: C:/xampp/htdocs/omr
WAMP: C:/wamp64/www/omr
LAMP: /var/www/html/omr


Open your browser and go to:

http://localhost/omr/index.php
👤 Login Credentials
Admin Login

Username: ASISH BOSS
Password: AK45
Role: Select "Administrator"

Student Login
Students need to register first:

Click "Create Student Account"
Fill in the registration form
Login with your email and password

📁 Project Structure
omr/
├── index.php              # Main login page
├── registration.php       # Student registration
├── question.html          # Quiz interface
├── admin_panel.php        # Admin dashboard
├── admin_login.php        # Admin login page
├── admin_logout.php       # Admin logout
├── logout.php             # Student logout
├── save_score.php         # Save quiz scores (AJAX)
├── config.php             # Database configuration
├── script.js              # Quiz logic
├── questions.js           # Question bank
├── style1.css             # Styling
├── useraccounts.sql       # Database schema
└── upgrade.sql            # Additional tables
🎮 How to Use
For Students

Register an Account

Go to registration page
Fill in: First Name, Last Name, Email, Phone, Password
Click "Create Account"


Login

Enter your email and password
Select "Student Portal"
Click "SIGN IN"


Take a Quiz

Click "Start Quiz"
Read the rules
Click "Continue"
Answer questions within 15 seconds
Click "Next Que" after each answer
View your final score


Replay

Click "Replay Quiz" to try again
Your new score will be saved



For Administrators

Login

Username: ASISH BOSS
Password: AK45
Select "Administrator"


View Dashboard

See total users, exams, average scores
View all quiz results with details
Search students by name or email


Track Performance

View student-wise performance
See best scores
Monitor exam attempts



🔧 Customization
Adding More Questions
Edit questions.js:
javascriptlet questions = [
    {
        numb: 6,
        question: "Your question here?",
        answer: "Correct Answer",
        options: [
            "Option 1",
            "Option 2",
            "Correct Answer",
            "Option 4"
        ]
    },
    // Add more questions...
];
Changing Timer Duration
Edit script.js (Line 39):
javascriptlet timeValue = 15;  // Change to desired seconds (e.g., 30)
Customizing Colors
Edit style1.css:
cssbody {
    background: #007bff;  /* Change primary color */
}
📊 Database Tables
users Table
Stores student information:

id, firstname, lastname, email, phonenumber, password

quiz_results Table
Stores quiz attempts:

id, user_id, subject, score, total, attempt_date

admin Table
Stores admin credentials:

id, username, password

🐛 Troubleshooting
Cannot connect to database
Error: SQLSTATE[HY000] [1049] Unknown database
Solution: Create the useraccounts database in phpMyAdmin first
Page not loading
Solution: Make sure Apache and MySQL are running in XAMPP/WAMP
Admin login not working
Solution: Use exact credentials:


Questions not showing
Solution: Check if questions.js is loaded in the HTML
🌐 Browser Compatibility

✅ Google Chrome (Recommended)
✅ Mozilla Firefox
✅ Microsoft Edge
✅ Safari
✅ Opera

📱 Responsive Design
The application is fully responsive and works on:

💻 Desktop
📱 Tablets
📱 Mobile phones

🤝 Contributing
Contributions are welcome! Feel free to:

Fork the repository
Create a new branch
Make your changes
Submit a pull request

📄 License
This project is licensed under the MIT License - see the LICENSE file for details.
👨‍💻 Author
Asish Kumar

GitHub: @Asishk9178
Repository: https://github.com/Asishk9178/omr

🙏 Acknowledgments

Bootstrap 5 for UI components
Font Awesome for icons
Google Fonts (Poppins)

📞 Support
For issues or questions:

Open an issue on GitHub
Email: asishkumar1045@gmail.com

🔮 Future Enhancements

 Multiple quiz subjects
 Question randomization
 Leaderboard system
 Email notifications
 Export results to PDF/Excel
 Time-based quiz sessions
 Question difficulty levels
