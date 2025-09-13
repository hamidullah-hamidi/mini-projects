package Decorator_Design_Pattern;

public class SpecialSandwich extends Restaurant{

    public SpecialSandwich(){
        description = "Special Sandwich";
    }

    @Override
    public double cost() {
        return 80;
    }
}
