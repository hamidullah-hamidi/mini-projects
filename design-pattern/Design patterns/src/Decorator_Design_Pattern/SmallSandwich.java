package Decorator_Design_Pattern;

public class SmallSandwich extends Restaurant{


     public SmallSandwich(){
        description = "Small Sandwich";
    }

    @Override
    public double cost() {
        return 30;
    }
}
