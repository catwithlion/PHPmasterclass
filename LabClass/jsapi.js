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
           const userList=document.getElementById("userList");
    //TODO to chnage the table id to userList
    data.forEach(user=> {
 
        const row=document.createElement("tr");
        row.innerHTML=`<td>${user.name}</td>
                       <td>${user.id}</td>
                       <td>${user.address.street}</td>
                       <td>${user.address.geo.lat}</td>`;
                       userList.appendChild(row);
    });

}).catch(error=>console.log(error));








async function getData(){
    const spinner=document.getElementById("spinner");
    try {
        const response= await fetch("https://jsonplaceholder.typicode.com/users");
        if (!response.ok){
throw new Error("API error");
        }
        
        await new promise((resolve)=>setTimeout(resolve,5000));
        const data =await response.json()

const userList=document.getElementById("userList");
    //TODO to chnage the table id to userList
    data.forEach(user=> {
 
        const row=document.createElement("tr");
        row.innerHTML=`<td>${user.name}</td>
                       <td>${user.id}</td>
                       <td>${user.address.street}</td>
                       <td>${user.address.geo.lat}</td>`;
                       userList.appendChild(row);
    });

    }
 catch(error){
    console.log(error)
 }
        
finally{//why it is not facing of the spinner>
    spinner.style.display="none";
}
}
