import axios from "axios";

// Configure axios instance with CSRF token
const axiosInstance = axios.create({
    headers: {
        "X-Requested-With": "XMLHttpRequest",
        "Accept": "application/json",
        "Content-Type": "application/json",
    },
});

// Function to get CSRF token from meta tag or cookie
const getCsrfToken = () => {
    // Try to get from meta tag first (most reliable)
    const metaToken = document.head.querySelector('meta[name="csrf-token"]');
    if (metaToken && metaToken.content) {
        return metaToken.content;
    }

    // Fallback: try to get from cookie (Laravel stores it as XSRF-TOKEN)
    const cookies = document.cookie.split(";");
    for (let cookie of cookies) {
        const [name, value] = cookie.trim().split("=");
        if (name === "XSRF-TOKEN") {
            return decodeURIComponent(value);
        }
    }

    return null;
};

// Function to update CSRF token
const updateCsrfToken = () => {
    const token = getCsrfToken();
    if (token) {
        axiosInstance.defaults.headers.common["X-CSRF-TOKEN"] = token;
        axiosInstance.defaults.headers.common["X-XSRF-TOKEN"] = token;
    } else {
        console.warn("CSRF token not found. Make sure the meta tag is present in the HTML head.");
    }
};

// Set CSRF token initially
updateCsrfToken();

// Update token on every request (in case it changes)
axiosInstance.interceptors.request.use(
    (config) => {
        // Always refresh token before each request
        updateCsrfToken();
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

// Handle 419 CSRF token mismatch errors and update token from response
axiosInstance.interceptors.response.use(
    (response) => {
        // Check if response contains a new CSRF token in headers
        const newToken = response.headers['x-csrf-token'] || response.headers['x-xsrf-token'];
        if (newToken) {
            // Update meta tag if it exists
            const metaToken = document.head.querySelector('meta[name="csrf-token"]');
            if (metaToken) {
                metaToken.setAttribute('content', newToken);
            }
            updateCsrfToken();
        }
        return response;
    },
    async (error) => {
        // Handle 419 CSRF token mismatch
        if (error.response && error.response.status === 419) {
            console.warn("CSRF token mismatch detected. Attempting to refresh...");
            
            // Wait a bit to allow any potential DOM updates (Inertia might update the meta tag)
            await new Promise(resolve => setTimeout(resolve, 100));
            
            // Try to refresh the token from meta tag (in case it was updated by Inertia or page refresh)
            updateCsrfToken();
            
            // Also try to get token from cookie (might be updated)
            const token = getCsrfToken();
            
            // If we have a token and the original request config, retry once
            if (token && error.config && !error.config._retry) {
                error.config._retry = true; // Prevent infinite retry loop
                
                // Update the failed request's headers with fresh token
                error.config.headers["X-CSRF-TOKEN"] = token;
                error.config.headers["X-XSRF-TOKEN"] = token;
                
                // Also update common headers for future requests
                axiosInstance.defaults.headers.common["X-CSRF-TOKEN"] = token;
                axiosInstance.defaults.headers.common["X-XSRF-TOKEN"] = token;
                
                console.log("Retrying request with refreshed CSRF token...");
                
                // Retry the request
                return axiosInstance.request(error.config);
            }
            
            // If still no token or already retried, show user-friendly error
            const errorMessage = "Your session has expired. Please refresh the page and try again.";
            error.message = errorMessage;
            error.userMessage = errorMessage;
            
            // Show alert to user
            if (typeof window !== 'undefined' && window.alert) {
                alert(errorMessage);
            }
        }
        
        return Promise.reject(error);
    }
);

export default axiosInstance;
