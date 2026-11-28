# Student Satisfaction Monitoring System (Random Forest)

A web-based system that monitors **student satisfaction with campus facilities** and determines **repair priorities** using the **Random Forest** algorithm, with **Decision Tree** as a comparison model.

This is the final project (skripsi) of **Ihsan Maulana**, Program Studi Ilmu Komputer, FMIPA, Universitas Pakuan (2026), titled *Implementasi Algoritma Random Forest pada Sistem Monitoring Kepuasan Mahasiswa terhadap Fasilitas Kampus Berbasis Web*. The web application is built on a CodeIgniter 3 base derived from the open-source project by [mrezadit](https://github.com/mrezadit).


## Research Summary

- **Data:** 265 survey responses from active Computer Science students, with 14 facility attributes (Likert scale 1 to 5)
- **Validation:** Stratified Hold-out, 70% training and 30% testing (186 and 79 records)
- **Result:** Random Forest reached 87.34% accuracy (precision 88.24%, recall 83.33%, F1-score 85.71%), outperforming Decision Tree at 75.95% accuracy
- **Finding:** WiFi stability is the top repair priority; the average dissatisfaction level is 41.14%


## Features

- **Import Data**: upload a CSV or Excel file with automatic validation (no empty or NULL values, at least 200 respondents, Likert values 1 to 5, at least 5 Likert attributes)
- **Preprocessing**: respondent names are anonymized, Likert columns are detected automatically, and a satisfaction label is generated from the average score
- **Random Forest**: bootstrap sampling, random feature selection, and majority voting
- **Decision Tree**: comparison model using Gini impurity
- **Model Evaluation**: accuracy, precision, recall, F1-score, and fit status (Good Fit or Overfitting)
- **Repair Priority**: facility ranking based on average satisfaction (Very High, High, Medium, Low)
- **Report**: analysis history, with CSV download of the results
- **Dashboard**: total respondents, total facilities, best model, and summary charts

**User roles:** Admin (imports data, runs the analysis, generates reports) and Pimpinan (views results and reports, downloads data).


## How It Works

1. Admin uploads the dataset in **Import Data**.
2. The system validates the data, anonymizes names, and detects the Likert attributes.
3. A satisfaction class is created from each respondent's average score:

   - 1.00 to 1.80: Very Dissatisfied
   - 1.81 to 2.60: Dissatisfied
   - 2.61 to 3.40: Fairly Satisfied
   - 3.41 to 4.20: Satisfied
   - 4.21 to 5.00: Very Satisfied

4. The data is split 70:30 with a stratified split.
5. Random Forest and Decision Tree are trained and evaluated.
6. The best model, repair priorities, and the report are shown on the dashboard.

Model parameters are set automatically from the dataset size (for 200 to 499 records: 100 trees, max depth 4, min samples 15).


## Tech Stack

- PHP 8.0 and CodeIgniter 3.1.11 (MVC)
- MySQL / MariaDB
- Apache (XAMPP)
- HTML, CSS, JavaScript, Chart.js
- SimpleXLSX (Excel import)

The Random Forest and Decision Tree algorithms are implemented in pure PHP.


## Dataset Format

- File type: `.csv` or `.xlsx`, with a header row
- At least **200 rows** and **5 Likert columns** (values 1 to 5)
- No empty or `NULL` cells
- Optional identity columns (`nama`, `npm`, `semester`, and so on) are not used as features
- The original survey data is not included in this repository because it contains respondent data


## How to Install

1. Extract the project to `xampp/htdocs`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Create a database named `db_production` in `localhost/phpmyadmin`.
4. Import `db/db_production.sql`.
5. Open `localhost/<project-folder-name>` in your browser.
6. Log in with the demo accounts listed in `READMEEE!!!.txt`.
7. Open **Import Data** and upload your dataset.


## Screenshot

**Login**

![Login](ss/ss1.png)

**Dashboard**

![Dashboard](ss/ss2.png)

**Import Data**

![Import Data](ss/ss3.png)

**Random Forest Analysis**

![Import Data](ss/ss4.png)

**Decision Tree Analysis**

![Import Data](ss/ss5.png)

**Model Evaluation**

![Import Data](ss/ss6.png)

**Improvement Priorities**

![Import Data](ss/ss7.png)

**Report Details**

![Import Data](ss/ss8.png)

**Print Report**

![Import Data](ss/ss9.png)


## Planned Improvements

- Hash passwords (demo passwords are plain text, for local use only)
- Use Query Builder bindings for all queries
- Store analysis results in the database instead of the session and JSON files


## Credits

- **Base project:** [mrezadit](https://github.com/mrezadit)
- **Framework:** [CodeIgniter 3](https://codeigniter.com), MIT License (see `license.txt`)
- **Final project, analysis, and system development:** Ihsan Maulana, Universitas Pakuan
- **Supervisors:** Asep Saepulrohman, S.Si., M.Si. and Kotim Subandi, S.Kom., M.T.