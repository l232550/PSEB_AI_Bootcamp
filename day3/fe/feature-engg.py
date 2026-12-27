
import pandas as pd

df = pd.DataFrame({
    'Student': ['Alice', 'Bob', 'Charlie', 'David', 'Eva'],
    'Marks': [85, 90, 78, 92, 88],
    'Attendance': [50, 71, 90, 82, 50],
    'Hours': [10, 15, 8, 20, 12]
})

df['Study_Score'] = df['Hours'] * df['Attendance']

print(df)
