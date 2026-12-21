# Shop Sales Analysis

A small data analysis project exploring shop sales, customer orders, and delivery performance. 

Built with Python, Pandas, SQLite, Matplotlib, and Streamlit.

## What's inside?

- Data cleaning and preprocessing
- SQLite database creation and SQL joins
- Sales analysis by category and month
- Delivery performance and customer rating analysis
- Interactive dashboard with Streamlit

## 🛠️ Tools & Technologies

- Python
- Pandas
- Matplotlib
- SQLite
- Streamlit

## 📂 Project Structure

```text
my_shop/
├── data/
│   ├── raw/
│   │   ├── customers.csv
│   │   └── orders.csv
│   ├── clean/
│   │   ├── orders_clean.csv
│   │   └── rejected_orders.csv
│   └──shop.db
├── charts/
├── pipeline.py
├── app.py
└── README.md

```

## How to Run

**1. Clone the repository**

```bash
git clone https://github.com/l232550/PSEB_AI_Bootcamp.git
cd my_shop
```

**2. Install dependencies**

```bash
pip install pandas matplotlib streamlit
```

**3. Add the datasets**

Place `customers.csv` and `orders.csv` inside `data/raw/`.

**4. Run the data pipeline**

```bash
python pipeline.py
```

**5. Launch the dashboard**

```bash
python -m streamlit run app.py
```

## A Few Findings

- Total sales: **Rs 310,950**
- Clean orders analysed: **44**
- Top-selling category: **Electronics**
- Fast deliveries had higher average ratings than slower deliveries.
- Lahore had the shortest median delivery time.

## Notes

This project uses a small sample dataset for learning and practice. The findings are based on the available data and may not represent real-world shopping trends.

## About

A hands-on project to practise data cleaning, SQL, exploratory data analysis, and dashboard development.

*Learning, analysing, and growing one project at a time!* 🌱💗 
