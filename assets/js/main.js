
// AJAX call to fetch data from the server
function nativeAjax() {
    console.log("worked");
    
    var xhr = new XMLHttpRequest();
    // xhr.open('GET', 'https://anapioficeandfire.com/api/character/583', true);
    xhr.open('GET', 'https://jsonplaceholder.typicode.com/users/2', true);
    xhr.onreadystatechange = function() {
        if(xhr.readyState == 4 && xhr.status == 200){
            // console.log("TRUE");

            var response = JSON.stringify(JSON.parse(xhr.responseText), null, 2);
            console.log(response);
            document.querySelector("#content").innerText = response.id;
        }
    };
xhr.send();

}

// nativeAjax();
function chars(char){
    
fetch('https://anapioficeandfire.com/api/characters/' + char)
    .then(response => {
        if(!response.ok){
            throw new Error('Networ ERROR!');
        }
        return response.json();
    })
        .then(data => {
            var formattedData = JSON.stringify(data, null, 2);
                document.querySelector("#content").innerText += char + " : " + data.name + '\n';
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

fetch('https://anapioficeandfire.com/api/books/1')
    .then(response => {
        if(!response.ok){
            throw new Error('Networ ERROR!');
        }
        return response.json();
    })
        .then(data => {
            var formattedData = JSON.stringify(data, null, 2);
            data.povCharacters.forEach(el => {
                chars(el.slice(-3));
            });
        })
        .catch(error => {
            console.error('Error:', error);
        });

        chars();

fetch('https://whatpulse.test/api/v1')
    .then(response => {
        if(!response.ok){
            throw new Error('Networ ERROR last!');
        }
        return response.json();
    })
        .then(data => {
            // var formattedData = JSON.stringify(data, null, 2);
            document.querySelector("#email").innerText = data;
        })
        .catch(error => {
            console.error('Error:', error);
        });
