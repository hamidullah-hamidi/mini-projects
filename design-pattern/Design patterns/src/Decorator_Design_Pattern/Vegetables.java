package Decorator_Design_Pattern;

public class Vegetables extends ComdimentDecorator{
    Restaurant restaurant;

    public Vegetables(Restaurant restaurant){
        this.restaurant = restaurant;
    }

    @Override
    public String getDescription() {
        return restaurant.getDescription()+ " + Vegetable";
    }

    @Override
    public double cost() {
        return 2 + restaurant.cost();
    }
}
