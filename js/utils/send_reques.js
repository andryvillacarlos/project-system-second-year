    export async function sendRequest(method, value, server) {
        try {
            const response = await fetch(server, {
                method: method,
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(value)
            });

            const data = await response.text();
            return data; 
        } catch (error) {
            console.error("Error:", error);
            return { error: "Request failed" };
        }

    }


 