package Decorator_Design_Pattern;

public class NormalSandwich extends Restaurant{

    public NormalSandwich(){
        description = "Normal Sandwich";
    }

    @Override
    public double cost() {
        return 60;
    }
}
