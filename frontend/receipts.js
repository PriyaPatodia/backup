function receiveStock(index){

let inventory = getInventory();

inventory[index].stock += 5;

saveInventory(inventory);

alert("Stock Updated");

}