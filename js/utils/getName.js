export async function getData(method,server){

    try {
     
     const response = await fetch(server,{
         method : method,
         headers : {
             "Content-Type" : "application/json"
         }
     });
 
 
     if(!response.ok){
         throw new Error("Error");
     }
 
     const data = response.json();
 
     return data;
 
    } catch (error) {
       console.error("Error : ", error);
    }
 
  }