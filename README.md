# Bharat Next Big Thing - Landing Ecosystem

The ultimate frontend facade and API backend for the Bharat Next Big Thing ecosystem. This project features a state-of-the-art interactive UI that showcases 25+ conceptual ecosystem verticals ranging from *Next Big Ayurveda* to *Next Big Energy*.

## Features

- **Interactive 4-Theme Engine**: Seamlessly switch between four distinct visual themes by simply clicking the top-left "Bharat NBT" hexagon logo.
  1. **Slate-Black**: Deep, dusty slate with warm ivory text and muted purple/bronze accents.
  2. **Pastel Companion**: Warm ivory background populated with light saffron, indigo, mint, and sky pastels.
  3. **Light Neon**: Ivory base augmented with bright pastel cyan, magenta, and lime.
  4. **Dark Neon**: Pitch black base illuminated by subtle neon cyan, magenta, and lime accents with a glowing cyan CTA.
- **Dynamic Cursor Gradient Blurs**: No matter which theme you select, the background features 4 subtle gradient light orbs that dynamically track and follow your cursor in real-time.
- **Ecosystem Grid**: A responsive glassmorphic grid mapping out 26 core projects natively in React.
- **Backend Syncing**: Toggling the theme instantly triggers a backend FastAPI sync to persist state choices across the architecture.

## Tech Stack

### Frontend
- React + Vite
- Vanilla CSS (`index.css`) with heavily refactored `[data-theme]` variable structures.
- `lucide-react` for iconography.
- React Router DOM for seamless navigation to modular pages (Ayurveda Hub, Algo Sandbox).

### Backend
- FastAPI (Python)
- Modular routing architecture.
- Cross-Origin Resource Sharing (CORS) configured.
- `/api/theme` endpoint seamlessly captures and maintains theme toggles.

## Running the Application

### 1. Start the Frontend
Navigate into the `frontend` directory and start the Vite development server:
```bash
cd frontend
npm install
npm run dev
```

### 2. Start the Backend
Navigate into the `backend` directory, install requirements, and run the FastAPI server:
```bash
cd backend
pip install -r requirements.txt
uvicorn main:app --reload --port 8000
```
