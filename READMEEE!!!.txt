// Student Satisfaction Monitoring System (Random Forest)
// Final project (skripsi) - Ihsan Maulana, Universitas Pakuan (2026)
// Base project: mrezadit (CodeIgniter 3)

// DEMO ACCOUNTS (for local use only)
1. Admin
   Username : Admin
   Password : Admin
2. Pimpinan
   Username : Pimpinan
   Password : Pimpinan

// REQUIREMENT
1. XAMPP
2. PHP (version 8.0.25, not tested with other version yet)

// HOW TO INSTALL
1. Copy and extract this folder to xampp/htdocs
2. Start Apache and MySQL in XAMPP
3. Create database with the name db_production in phpmyadmin
4. Import database file from /db/db_production.sql
5. Run this system in a browser (localhost/<project-folder-name>), then input login information
6. Open Import Data and upload your dataset
7. Enjoy

// FEATURES
1. Dashboard - Total respondents, total facilities, best model, and summary charts
2. Import Data - Upload CSV or Excel dataset with automatic validation
3. Preprocessing - Name anonymization, Likert column detection, and satisfaction label from average score
4. Random Forest - Bootstrap sampling, random feature selection, and majority voting
5. Decision Tree - Comparison model using Gini impurity
6. Model Evaluation - Accuracy, precision, recall, F1-score, and fit status (Good Fit or Overfitting)
7. Repair Priority - Facility ranking based on average satisfaction (Very High, High, Medium, Low)
8. Report - Analysis history, with CSV download of the results

// USER ROLES
1. Admin - Import data, run the analysis, generate reports
2. Pimpinan - View results and reports, download data

// DATASET FORMAT
1. File type: .csv or .xlsx, with a header row
2. At least 200 rows and 5 Likert columns (values 1 to 5)
3. No empty or NULL cells
4. Identity columns (nama, npm, semester, and so on) are optional and not used as features
5. The original survey data is not included because it contains respondent data