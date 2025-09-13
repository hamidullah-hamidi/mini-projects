package Decorator_Design_Pattern;

public class Frise extends ComdimentDecorator{
    Restaurant restaurant;

    public  Frise(Restaurant restaurant){
        this.restaurant = restaurant;
    }

    @Override
    public String getDescription() {
        return restaurant.getDescription() + " + Frise";
    }

    @Override
    public double cost() {
        return 20 + restaurant.cost();
    }
}
