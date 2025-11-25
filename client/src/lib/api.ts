/**
 * API Client for PHP Backend
 * Replaces tRPC client with simple fetch-based API calls
 */

// API Base URL - WordPress REST API endpoint
const API_BASE_URL = import.meta.env.VITE_API_URL || "https://btssteuer6739.live-website.com/wp-json/rei-steuer/v1";

export interface QualityRatings {
  kitchen: { quality: number; condition: number };
  bathroom: { quality: number; condition: number };
  floor: { quality: number; condition: number };
  windows: { quality: number; condition: number };
}

export interface Dossier {
  id: number;
  title?: string;
  address: string;
  latitude?: string;
  longitude?: string;
  propertyType: "apartment" | "house" | "multiFamily";
  subtype?: string;
  dealType: "sale" | "rent" | "saleAndRent";
  buildingYear?: number;
  renovationYear?: number;
  netLivingArea?: number;
  energyLabel?: string;
  floorNumber?: number;
  numberOfFloors?: number;
  numberOfRooms?: number;
  numberOfBathrooms?: number;
  balconyTerraceArea?: number;
  gardenArea?: number;
  garageSpaces?: number;
  outdoorParkingSpaces?: number;
  heatingType?: string;
  isNewBuilding?: boolean;
  hasLift?: boolean;
  askingPrice?: number;
  virtualTourLink?: string;
  description?: string;
  qualityRatings?: QualityRatings;
  createdAt?: string;
  updatedAt?: string;
}

/**
 * Fetch all dossiers (not implemented for WordPress - use backend)
 */
export async function getAllDossiers(): Promise<Dossier[]> {
  // This endpoint is not needed for the form submission
  // Dossiers are managed in WordPress backend
  return [];
}

/**
 * Fetch single dossier by ID
 */
export async function getDossierById(id: number): Promise<Dossier> {
  const response = await fetch(`${API_BASE_URL}/dossier/${id}`);

  if (!response.ok) {
    throw new Error("Failed to fetch dossier");
  }

  return response.json();
}

export type CreateDossierInput = Omit<
  Dossier,
  "id" | "createdAt" | "updatedAt"
> & {
  id?: never;
};

/**
 * Create new dossier via WordPress REST API
 */
export async function createDossier(
  data: CreateDossierInput
): Promise<any> {
  const response = await fetch(`${API_BASE_URL}/dossier`, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(data),
  });

  if (!response.ok) {
    const error = await response.json();
    throw new Error(error.message || "Failed to create dossier");
  }

  return response.json();
}

/**
 * Update existing dossier (not implemented for WordPress form)
 */
export async function updateDossier(
  id: number,
  data: Partial<Dossier>
): Promise<Dossier> {
  throw new Error("Update not implemented for WordPress integration");
}

/**
 * Delete dossier (not implemented for WordPress form)
 */
export async function deleteDossier(id: number): Promise<{ success: boolean }> {
  throw new Error("Delete not implemented for WordPress integration");
}
