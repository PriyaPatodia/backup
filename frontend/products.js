function addProduct(){

let name = document.getElementById("productName").value;
let stock = document.getElementById("productStock").value;

let inventory = getInventory();

inventory.push({
    name: name,
    stock: Number(stock)
});

saveInventory(inventory);

alert("Product Added");

}