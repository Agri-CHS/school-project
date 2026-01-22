public class FashionItem {
    protected String itemId;
    protected String name;
    protected double price;
    protected String size;

    public FashionItem(String itemId, String name, double price, String size) {
        this.itemId = itemId;
        this.name = name;
        this.price = price;
        this.size = size;
    }

    public void displayDetails() {
        System.out.println("ID: " + itemId);
        System.out.println("Name: " + name);
        System.out.println("Price: " + price);
        System.out.println("Size: " + size);
    }

    public double calculatePrice() {
        return price;
    }

    public String getName() {
        return name;
    }
}