import numpy as np

def main():
    print("welcome to my numpy calculator")
    
    a=int(input("pls enter the first number: "))
    b=int(input("Pls enter the second number: "))
    
    sum=np.add(a,b)
    diff=np.subtract(a,b)
    mul=np.multiply(a,b)
    div=np.divide(a,b)
    mod=np.mod(a,b)
    rem=np.remainder(a,b)
    
    print("that's all, thank you :)")
    