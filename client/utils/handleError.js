export function handleError(err){
    if(err.response && err.response.data && err.response.data.error){
        alert( err.response.data.error.message);
        console.error(err.response.data.error.message);
    }else{
        alert("Network error, please try again later");
        console.error(err);
    }
}