package Decorator_Design_Pattern;

public abstract class Restaurant {
     String description = "Welcome to our restaurant";

     public  String getDescription (){
        return description;
    }

    public abstract double cost();
}
