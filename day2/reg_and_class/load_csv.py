import pandas as pd

# Load CSV file
df = pd.read_csv("students.csv")

# Display the complete dataset
print(df)

# Display first 5 rows
print(df.head())

# Display dataset information
print(df.info())