package Decorator_Design_Pattern;

public class Sausage extends ComdimentDecorator{
    Restaurant restaurant;

    public Sausage(Restaurant restaurant){
        this.restaurant = restaurant;
    }

    @Override
    public String getDescription() {
        return restaurant.getDescription() + " + Sasage";
    }

    @Override
    public double cost() {
        return 10+restaurant.cost();
    }
}
