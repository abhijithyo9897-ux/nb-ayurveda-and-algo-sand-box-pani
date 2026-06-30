from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from api import ayurveda, algorithms, theme

app = FastAPI(
    title="Bharat Next Big Thing Project API",
    description="Core backend for Ayurveda, Elixir, and Theoretical Algo database services",
    version="1.0.0"
)

# Allow CORS for React frontend
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

app.include_router(ayurveda.router, prefix="/api/ayurveda", tags=["Ayurveda"])
app.include_router(algorithms.router, prefix="/api/algorithms", tags=["Algorithms"])
app.include_router(theme.router, prefix="/api/theme", tags=["Theme"])

@app.get("/")
def read_root():
    return {"message": "Welcome to Bharat Next Big Thing API"}
