
class Calc:
    
    def sum(a, b):
        return a+b

    def prod(a, b):
        return a*b

    def diff(a,b):
        return a-b

    def modulus(a,b):
        return a%b

    def divide(a,b):
        if b!=0:
            return a/b
        else:
            return("Pls try again with the second number not equal to 0")
            
    def power(a,b):
        return a**b
    
    
def main():
    print("welcome to my calculator")
    
    print(Calc.sum(10,12))
    print(Calc.prod(2,3))
    print(Calc.diff(8,4))
    print(Calc.modulus(4,2))
    print(Calc.divide(4,2))
    print(Calc.divide(5,0))
    print(Calc.power(2,3))
    
    #running my calculator with input() function
    a=int(input("pls enter the first number: "))
    b=int(input("Pls enter the second number: "))
    
    print("My calculator ran with your values")
    
    print(Calc.sum(a,b))
    print(Calc.prod(a,b))
    print(Calc.diff(a,b))
    print(Calc.modulus(a,b))
    print(Calc.divide(a,b))
    print(Calc.divide(a,b))
    print(Calc.power(a,b))

if __name__=="__main__":
     main()
    
        

    
    