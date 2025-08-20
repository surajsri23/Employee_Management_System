# 📌 Employee Management System (EMS) in PHP & MySQL

A beginner-friendly web application for managing employee records, built with core PHP and MySQL. This project demonstrates fundamental CRUD (Create, Read, Update, Delete) operations in a clean and simple interface.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

---

## 📖 Project Overview

The Employee Management System (EMS) is a simple yet effective web application designed to handle employee data within an organization. It provides essential functionalities to add, view, edit, and delete employee records seamlessly. This project serves as an excellent starting point for beginners to understand the core concepts of web development using PHP for server-side logic and MySQL for database management.

---

## ✨ Key Features

* **✅ Create:** Add new employee records with details like name, email, and position.
* **✅ Read:** View a complete list of all employees in a clean, tabular format.
* **✅ Update:** Easily edit and update the information of existing employees.
* **✅ Delete:** Remove employee records from the database.
* **💻 Responsive UI:** A simple and intuitive user interface built with HTML, CSS, and JavaScript.
* **🗄️ Database Integration:** Robust backend powered by PHP and MySQL for persistent data storage.

---

## 🛠️ Technologies Used

* **Frontend:** HTML, CSS, JavaScript
* **Backend:** Core PHP
* **Database:** MySQL
* **Server Environment:** Apache (XAMPP or WAMP is recommended)

---

## ⚙️ Getting Started

Follow these instructions to get a copy of the project up and running on your local machine.

### Prerequisites

Make sure you have a local server environment installed. We recommend using **XAMPP**:
* [Download XAMPP](https://www.apachefriends.org/download.html) (includes Apache, PHP, and MySQL)

### Installation & Setup

1.  **Clone the Repository**
    Open your terminal or command prompt and run:
    ```bash
    git clone [https://github.com/](https://github.com/)surajsri23/Employee_Management_System.git
    cd Employee_Management_System
    ```

2.  **Place in `htdocs`**
    Move the cloned project folder into the `htdocs` directory of your XAMPP installation (e.g., `C:/xampp/htdocs/`).

3.  **Create the Database**
    * Start **Apache** and **MySQL** from the XAMPP Control Panel.
    * Open your web browser and navigate to `http://localhost/phpmyadmin/`.
    * Create a new database and name it `ems_db`.
    * Select the `ems_db` database, go to the **Import** tab, and upload the `ems_db.sql` file located in the `/database` folder of the project.

4.  **Configure Database Connection**
    * Open the `db.php` file in your code editor.
    * Verify that the database credentials match your local setup. The default for XAMPP is usually correct.
    ```php
    <?php
    $conn = new mysqli("localhost", "root", "", "ems_db");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    ?>
    ```

5.  **Run the Application**
    Open your browser and go to the following URL:
    ```
    http://localhost/employee-management-system/
    ```
    You should now see the application running! 🎉

---

## 📂 Project Structure
```
employee-management-system/
│
├── style.css                  # css file
├── database/
│   └── ems_db.sql        # Database dump file                  
├── add.php               # Page to add a new employee
├── db.php                # Database connection configuration
├── delete.php            # Script to delete an employee
├── edit.php              # Page to edit employee details
├── index.php             # Main page - lists all employees
└── README.md             # Project documentation
```

---

## 📸 Screenshots

*(Add a few screenshots of your running application here to showcase its features)*

**Example:**
`![EMS Homepage](link-to-your-screenshot.png)`

---

## 🚀 Future Enhancements

Here are some ideas for future improvements:
* **User Authentication:** Implement login and registration for users.
* **Role-Based Access:** Create different roles (e.g., Admin, User) with varying permissions.
* **Search & Pagination:** Add a search bar and pagination for easier navigation.
* **Data Export:** Allow users to export employee data to CSV or PDF formats.
* **AJAX Operations:** Use AJAX to perform CRUD operations without reloading the page.

---

## 🤝 Contributing

Contributions are welcome! If you have suggestions for improving the project, feel free to fork the repository and submit a pull request. You can also open an issue with the tag "enhancement".

1.  Fork the Project
2.  Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3.  Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4.  Push to the Branch (`git push origin feature/AmazingFeature`)
5.  Open a Pull Request

---

## 📄 License

This project is distributed under the MIT License. See the `LICENSE` file for more information.

---

## 👨‍💻 Author

**Suraj Srivastav**

* **Email:** `[suraj.srivastav23@yahoo.com]`