export function handleError(err){
    if(err.response && err.response.data && err.response.data.error){
        alert("Server error, please try agani");
        console.error(err.response.data.error.message);
    }else{
        alert("Network error, please try again later");
        console.error(err);
    }
}