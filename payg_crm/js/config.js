/**
 * FINAL FIXED CONFIG
 * Forces API to call the correct path:
 * https://superchat.in/payg/api/<endpoint>
 */

const API_BASE = "https://superchat.in/payg/api";

async function apiFetch(endpoint, options = {}) {

    // remove leading slash
    endpoint = endpoint.replace(/^\/+/, "");

    // CREATE FULL URL
    const url = `${API_BASE}/${endpoint}`;

    console.log("Calling API:", url);

    const config = {
        ...options,
        headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            ...(options.headers || {})
        }
    };

    try {
        const response = await fetch(url, config);

        // Read raw text to diagnose HTML responses
        const text = await response.text();

        try {
            return JSON.parse(text);
        } catch (e) {
            console.error("Invalid JSON response:", text);
            return {
                success: false,
                error: "Invalid JSON from server",
                raw: text,
                url
            };
        }

    } catch (err) {
        console.error("API Error:", err);
        return { success: false, error: err.message };
    }
}

window.apiFetch = apiFetch;
