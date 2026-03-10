# math game
import random

x = random.randint(1,10)
y = random.randint(1,10)

while True:
    print("1. main")
    print("2. quit")
    cois = int(input("= "))
    if cois == 1:
        print("--Level--")
        print("1. easy")
        print("2. medium")
        print("3. hard")
        print("4. asia")
        play = int(input("= "))
    if play == 1:
        print(" level easy")
        print(x,"+",y)
        ans = int(input("= "))
        if ans == (x + y):
            print("okelah")
            break
        else:
            print("kamu cupu")
            break
    elif play == 2:
        print("level medium")
        print(x,"+",x,"-",y)
        ans = int(input("= "))
        if ans == (x + x - y):
            print("not bad")
            break
        else:
            print("okelah masih bisa")
            break
    elif play == 3:
        print("hard")
        print(x,"x",y,"+",x,"-",y)
        ans = int(input("= "))
        if ans == (x * y + x - y):
            print("Boleh la bole")
            break
        else:
            print("kamu pasti bisa")
            break
    elif play == 4:
        print("asia")
        print(x,"x",y,"x",x,"/",y,"x",x,"x",y,"/",x,"x",y)
        ans = int(input("= "))
        if ans == (x * y * x / y * x * y / x * y):
            print("Ampun ")
            break
        else:
            print("yu jirr")
            break