/**
 * API Client for PHP Backend
 * Replaces tRPC client with simple fetch-based API calls
 */

// API Base URL - change this to your IONOS domain after deployment
const API_BASE_URL = import.meta.env.VITE_API_URL || "/api";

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
  additionalFields?: any;
  createdAt?: string;
  updatedAt?: string;
}

/**
 * Fetch all dossiers
 */
export async function getAllDossiers(): Promise<Dossier[]> {
  const response = await fetch(`${API_BASE_URL}/dossiers.php`);

  if (!response.ok) {
    throw new Error("Failed to fetch dossiers");
  }

  return response.json();
}

/**
 * Fetch single dossier by ID
 */
export async function getDossierById(id: number): Promise<Dossier> {
  const response = await fetch(`${API_BASE_URL}/dossiers.php?id=${id}`);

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
 * Create new dossier
 */
export async function createDossier(
  data: CreateDossierInput
): Promise<Dossier> {
  const response = await fetch(`${API_BASE_URL}/dossiers.php`, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(data),
  });

  if (!response.ok) {
    const error = await response.json();
    throw new Error(error.error || "Failed to create dossier");
  }

  return response.json();
}

/**
 * Update existing dossier
 */
export async function updateDossier(
  id: number,
  data: Partial<Dossier>
): Promise<Dossier> {
  const response = await fetch(`${API_BASE_URL}/dossiers.php`, {
    method: "PUT",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({ ...data, id }),
  });

  if (!response.ok) {
    const error = await response.json();
    throw new Error(error.error || "Failed to update dossier");
  }

  return response.json();
}

/**
 * Delete dossier
 */
export async function deleteDossier(id: number): Promise<{ success: boolean }> {
  const response = await fetch(`${API_BASE_URL}/dossiers.php?id=${id}`, {
    method: "DELETE",
  });

  if (!response.ok) {
    const error = await response.json();
    throw new Error(error.error || "Failed to delete dossier");
  }

  return response.json();
}
