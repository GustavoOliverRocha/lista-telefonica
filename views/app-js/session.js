//var usuario = {nome: 'Default'};
async function validarSessao(obj) {
    const url = `${BASE_API_URL}/usuario/validar/`;

    try {
        const response = await fetch(url, { method: 'GET', });
        
        const result = await response.json();
        console.log(result);
        if (!result.data.session) {
            window.location.href = `${BASE_URI}/login/?session_expired=true`;
        }
        obj.usuario = result.data.user;
    } catch (error) {
        //response.text();
        console.log(error);
    } 
}

async function logout(){
    const url = `${BASE_API_URL}/usuario/logout/`;

    try {
        const response = await fetch(url, { method: 'GET', });
        
        //const result = await response.json();
        window.location.reload();
        /*console.log(result);
        if (!result.data.session) {
            window.location.href = `${BASE_URI}/login/?session_expired=true`;
        }
        obj.usuario = result.data.user;*/
    } catch (error) {
        //response.text();
        console.log(error);
    } 
}