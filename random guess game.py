import random
class Guess_game:
    lower_range=int(input("Enter the lower range:  "))
    upper_range=int(input("Enter the upper range:  "))
    count=6
    x=(random.randint(lower_range,upper_range))
    
    def Guess(x,count):
        for i in range(count):
                guessed_number=int(input("Enter your guessed number:  "))
                if guessed_number<x:
                    print("Too low!. TRY AGAIN")
                    count+=1
                elif guessed_number>x:
                    print("too high!.TRY AGAIN")
                    count+=1
                else:
                    print("you guessed the right number")
                    break
        return


Guess_game.Guess(Guess_game.x, Guess_game.count)


            

        




    
