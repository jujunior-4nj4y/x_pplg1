import os
import time

def cls():
    os.system("cls" if os.name == "nt" else "clear")

def slow(text, delay=0.05):
    for c in text:
        print(c, end="", flush=True)
        time.sleep(delay)
    print()

cls()
slow("RUMAH TANPA NAMA")
slow("Sebuah game horror teks...\n")
time.sleep(1)

slow("Kamu terbangun di sebuah ruangan gelap. Bau apek memenuhi udara.")
slow("Di sebelahmu terdapat dua benda...")
print("1. Senter rusak")
print("2. Pisau dapur berkarat")
senjata = int(input("Ambil apa? = "))

cls()
slow("Kamu berdiri perlahan...")
slow("Tiba-tiba terdengar suara *gedorrrrr* dari lorong...\n")
time.sleep(1)

slow("Dari gelap muncul siluet tubuh tinggi kurus...")
slow("Matanya seperti kosong... menatap langsung ke arahmu.\n")

print("1. Sembunyi di balik meja")
print("2. Coba lari ke pintu belakang")
aksi1 = int(input("="))

cls()

if aksi1 == 1:
    slow("Kamu merunduk dan bersembunyi...")
    slow("Sosok itu berjalan pelan... semakin dekat...")
    time.sleep(2)
    
    if senjata == 2:
        slow("Sosok itu membuka meja...")
        slow("Kamu langsung menusuknya dengan pisau berkarat!")
        slow("Ia mengerang, tersungkur ke lantai!")
        selamat = True
    else:
        slow("Sosok itu membuka meja...")
        slow("Kamu hanya memegang senter rusak... tidak berguna.")
        slow("Sosok itu menarikmu keluar... gelap menelanmu.")
        selamat = False

else:
    slow("Kamu berlari sekeras mungkin menuju pintu belakang...")
    slow("Langkah sosok itu terdengar mengejar cepat sekali!")
    time.sleep(1)

    if senjata == 1:
        slow("Kamu menyalakan senter... cahaya menyilaukan sesaat.")
        slow("Sosok itu terhenti! Kamu berhasil kabur dari pintu!")
        selamat = True
    else:
        slow("Pisau di tanganmu membuatmu lari lambat...")
        slow("Sosok itu menangkapmu sebelum kamu sampai ke pintu.")
        selamat = False

cls()

# Ending
if selamat:
    slow("Kamu berhasil keluar dari rumah itu...")
    slow("Namun ketika menoleh ke belakang...")
    slow("Rumah itu... hilang. Menghilang begitu saja.")
    slow("ENDING: SELAMAT (sementara...)")
else:
    slow("Tubuhmu terasa dingin...")
    slow("Sosok itu membawamu ke kegelapan abadi...")
    slow("ENDING: TERPERANGKAP SELAMANYA")
