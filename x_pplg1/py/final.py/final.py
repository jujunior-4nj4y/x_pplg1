regular =["teri","gurame","salmon","kakap merah","sapu sapu"]
rare =["grand elmaja","megalodon","bane","bluefin tuna","godzilla"]
switch = [0,1]
category = random.choice(switch)

if category == 0 :
    fish = random.choice(regular)
    elif category == 1 :
        fish = random.choice(rare)

        ikan_health = 1000
        player_health = 1000

        ikan_hit = random.randint(1,10)
        player_hit = random.randint(1,10)

        def menu():
            print("mancing mania")
            print(f"ikan = {ikan_health}hp")
             print(f"player = {player_health}hp")
             input("klik enter to continue")

             def fish_hit():
                global ikan_health,ikan_hit
                ikan_health = ikan_health - ikan_hit

                def user_hit():
                    player_health = player_health - player_hit

                    while true:
                        menu()
                        fish_hit()
                        player_hit()
                         