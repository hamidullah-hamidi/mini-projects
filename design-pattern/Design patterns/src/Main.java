import Decorator_Design_Pattern.*;

public class Main {
    public static void main(String[] args) {
        Restaurant order1 = new SmallSandwich();
        order1 = new Vegetables(order1);
        System.out.println("Order 1: "+order1.getDescription() +": $"+ order1.cost());

        Restaurant order2 = new NormalSandwich();
        order2 = new Falafel(order2);
        order2 = new Frise(order2);
        System.out.println("Order 2: "+order2.getDescription() +": $"+ order2.cost());

        Restaurant order3 = new SpecialSandwich();
        order3 = new Falafel(order3);
        order3 = new Frise(order3);
        order3 = new Sausage(order3);
        order3 = new Vegetables(order3);
        System.out.println("Order 3: "+order3.getDescription() +": $"+ order3.cost());
    }
}