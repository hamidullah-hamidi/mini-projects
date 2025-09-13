package Decorator_Design_Pattern;

public class Falafel extends ComdimentDecorator {
    Restaurant restaurant;

    public Falafel(Restaurant restaurant) {
        this.restaurant = restaurant;
    }

    @Override
    public String getDescription() {
        return restaurant.getDescription() + " + Falafel";
    }

    @Override
    public double cost() {
        return 5 + restaurant.cost();
    }
}
