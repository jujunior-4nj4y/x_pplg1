  import os,time,random

  angka = random.randint(1,50)

  def checkwin(tebak):
    global angka
    if tebak == angka:
        return 0
        elif tebak < angka:
            return 1
        elif tebak > angka:
            return 2


  while true:
    os.system("clear")
    print("tebak angka 1 sampe 50")
    guess = int(input("tebkala?? "))
    if checkwin(guess) == 0:
        print("angka tertebak!",angka)
        breakelif checkwin(guess) == 1:
        print("tebakan terlalu kecil")
        continue
        elif checkwin(guess) == 2:
            print("tebakan terlalu besar")
            continue