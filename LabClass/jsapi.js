console.log("frist element");
setTimeout(()=>{
    console.log("this is async code");

},5000);
console.log("this is second statement");
const promise=new Promise((resolve,reject)=>{
    let payment=true;
    if(payment){
resolve({message:"payment is sucessfull",amount:5000});
    }else{
        reject({message:"payment is unsuccesfull",amount:5000});
    }
});
promise.then( data=>{
    console.log(data.message);
    console.log(data.amount);
}).catch(error=>console.log(error.message));
fetch("https://jsonplaceholder.typicode.com/users")
.then(res=>res.json())
.then(data=>{
    console.log(data)
}).catch(error=>console.log(error));