import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Card } from "@/components/ui/card";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { Checkbox } from "@/components/ui/checkbox";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { StarRating } from "@/components/ui/star-rating";
import { useLocation } from "wouter";
import { Loader2, ArrowLeft, Bath, Utensils, Layers, SquareStack } from "lucide-react";
import { createDossier } from "@/lib/api";
import { toast } from "sonner";

const ENERGY_LABELS = ["A+", "A", "B", "C", "D", "E", "F", "G"];
const HEATING_TYPES = [
  "Gas",
  "Öl",
  "Wärmepumpe",
  "Fernwärme",
  "Elektro",
  "Solar",
  "Sonstiges",
];
// Star rating descriptions for each category
const KITCHEN_QUALITY_DESCRIPTIONS: { [key: number]: string } = {
  1: "Einfach: Unteres Preissegment, klein nur Basisfunktionen.",
  2: "Normal: Mittleres Preissegment, Standardgeräte",
  3: "Gehoben: Markengeräte, geräumige Ausführung",
  4: "Luxus: Exklusive Geräte, hochwertige Materialien, grosszügig",
};

const BATHROOM_QUALITY_DESCRIPTIONS: { [key: number]: string } = {
  1: "Günstige Ausstattung",
  2: "Standardausstattung, normales Material",
  3: "Hochwertiges Material / Ausstattung, hochwertige Fliesen",
  4: "Sehr geräumig, exklusives Material (z.B. Naturstein)",
};

const FLOOR_QUALITY_DESCRIPTIONS: { [key: number]: string } = {
  1: "Einfach: Bodenbelag in unterem Preissegment (z.B. PVC, Teppich)",
  2: "Normal: Bodenbelag in mittlerem Preissegment (z.B. Laminat, Teppich)",
  3: "Gehoben: Parkett, Fliesen",
  4: "Luxus: Naturstein, aufwändiges Holzparkett",
};

const WINDOWS_QUALITY_DESCRIPTIONS: { [key: number]: string } = {
  1: "Einfach: Einfachverglasung",
  2: "Normal: Isolierverglasung",
  3: "Gehoben: Isolierverglasung, Sonnenschutz",
  4: "Luxus: Raumhohe Fenster, Hochsicherheitsglas",
};

const CONDITION_DESCRIPTIONS: { [key: number]: string } = {
  1: "Modernisierungsbedürftig",
  2: "Gut in Stand gehalten",
  3: "Neu / kürzlich modernisiert",
};

export default function DossierFormNew() {
  const [, navigate] = useLocation();
  const [isLoading, setIsLoading] = useState(false);
  const [propertyType, setPropertyType] = useState<
    "apartment" | "house" | "multiFamily"
  >("apartment");
  const [dealType, setDealType] = useState<"sale" | "rent" | "saleAndRent">(
    "sale"
  );

  const [formData, setFormData] = useState({
    title: "",
    address: "",
    latitude: "",
    longitude: "",
    subtype: "",
    buildingYear: "",
    renovationYear: "",
    netLivingArea: "",
    energyLabel: "",
    floorNumber: "",
    numberOfFloors: "",
    numberOfRooms: "",
    numberOfBathrooms: "",
    balconyTerraceArea: "",
    gardenArea: "",
    garageSpaces: "",
    outdoorParkingSpaces: "",
    heatingType: "",
    isNewBuilding: false,
    hasLift: false,
    askingPrice: "",
    virtualTourLink: "",
    description: "",
  });

  const [qualityRatings, setQualityRatings] = useState({
    kitchen: { quality: 0, condition: 0 },
    bathroom: { quality: 0, condition: 0 },
    floor: { quality: 0, condition: 0 },
    windows: { quality: 0, condition: 0 },
  });

  const handleInputChange = (
    e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement>
  ) => {
    const { name, value, type } = e.target as HTMLInputElement;
    setFormData(prev => ({
      ...prev,
      [name]:
        type === "checkbox" ? (e.target as HTMLInputElement).checked : value,
    }));
  };

  const handleSelectChange = (name: string, value: string) => {
    setFormData(prev => ({
      ...prev,
      [name]: value,
    }));
  };

  const handleQualityChange = (
    category: string,
    field: string,
    value: number
  ) => {
    setQualityRatings(prev => ({
      ...prev,
      [category]: {
        ...prev[category as keyof typeof qualityRatings],
        [field]: value,
      },
    }));
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);

    try {
      const result = await createDossier({
        title: formData.title || undefined,
        address: formData.address,
        latitude: formData.latitude || undefined,
        longitude: formData.longitude || undefined,
        propertyType,
        subtype: formData.subtype || undefined,
        dealType,
        buildingYear: formData.buildingYear
          ? parseInt(formData.buildingYear)
          : undefined,
        renovationYear: formData.renovationYear
          ? parseInt(formData.renovationYear)
          : undefined,
        netLivingArea: formData.netLivingArea
          ? parseInt(formData.netLivingArea)
          : undefined,
        energyLabel: formData.energyLabel || undefined,
        floorNumber: formData.floorNumber
          ? parseInt(formData.floorNumber)
          : undefined,
        numberOfFloors: formData.numberOfFloors
          ? parseInt(formData.numberOfFloors)
          : undefined,
        numberOfRooms: formData.numberOfRooms
          ? parseInt(formData.numberOfRooms)
          : undefined,
        numberOfBathrooms: formData.numberOfBathrooms
          ? parseInt(formData.numberOfBathrooms)
          : undefined,
        balconyTerraceArea: formData.balconyTerraceArea
          ? parseInt(formData.balconyTerraceArea)
          : undefined,
        gardenArea: formData.gardenArea
          ? parseInt(formData.gardenArea)
          : undefined,
        garageSpaces: formData.garageSpaces
          ? parseInt(formData.garageSpaces)
          : undefined,
        outdoorParkingSpaces: formData.outdoorParkingSpaces
          ? parseInt(formData.outdoorParkingSpaces)
          : undefined,
        heatingType: formData.heatingType || undefined,
        isNewBuilding: formData.isNewBuilding,
        hasLift: formData.hasLift,
        askingPrice: formData.askingPrice
          ? parseInt(formData.askingPrice)
          : undefined,
        virtualTourLink: formData.virtualTourLink || undefined,
        description: formData.description || undefined,
        additionalFields: { qualityRatings },
      });

      if (result) {
        toast.success("Dossier erfolgreich erstellt!");
        navigate("/confirmation");
      }
    } catch (error) {
      console.error("Fehler beim Erstellen des Dossiers:", error);
      toast.error("Fehler beim Erstellen des Dossiers");
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-gray-50 p-4">
      <div className="max-w-4xl mx-auto">
        <Button
          variant="outline"
          onClick={() => navigate("/")}
          className="mb-4 gap-2"
        >
          <ArrowLeft className="h-4 w-4" />
          Zurück
        </Button>

        <div className="mb-8">
          <h1 className="text-3xl font-bold text-gray-900">Neues Dossier</h1>
          <p className="text-gray-600 mt-2">
            Erstellen Sie ein neues Immobilien-Dossier
          </p>
        </div>

        <form onSubmit={handleSubmit} className="space-y-8">
          {/* Basic Information */}
          <Card className="p-6">
            <h2 className="text-xl font-semibold mb-6 text-gray-900">
              Grundinformationen
            </h2>

            <div className="space-y-4">
              <div>
                <Label
                  htmlFor="title"
                  className="text-sm font-medium text-gray-700"
                >
                  Titel
                </Label>
                <Input
                  id="title"
                  name="title"
                  type="text"
                  placeholder="Immobilientitel eingeben"
                  value={formData.title}
                  onChange={handleInputChange}
                  maxLength={60}
                  className="mt-1"
                />
                <p className="text-xs text-gray-500 mt-1">
                  {formData.title.length} / 60
                </p>
              </div>

              <div>
                <Label
                  htmlFor="address"
                  className="text-sm font-medium text-gray-700"
                >
                  Adresse <span className="text-red-500">*</span>
                </Label>
                <Input
                  id="address"
                  name="address"
                  type="text"
                  placeholder="Adresse eingeben"
                  value={formData.address}
                  onChange={handleInputChange}
                  required
                  className="mt-1"
                />
              </div>

              {/* Property Type Selection */}
              <div>
                <Label className="text-sm font-medium text-gray-700 mb-3 block">
                  Immobilientyp
                </Label>
                <div className="grid grid-cols-3 gap-4">
                  {(["apartment", "house", "multiFamily"] as const).map(
                    type => (
                      <button
                        key={type}
                        type="button"
                        onClick={() => setPropertyType(type)}
                        className={`p-4 rounded-lg border-2 transition-all ${
                          propertyType === type
                            ? "border-blue-500 bg-blue-50"
                            : "border-gray-200 bg-white hover:border-gray-300"
                        }`}
                      >
                        <div className="text-2xl mb-2">
                          {type === "apartment" && "🏢"}
                          {type === "house" && "🏠"}
                          {type === "multiFamily" && "🏘️"}
                        </div>
                        <p className="text-sm font-medium text-gray-700">
                          {type === "apartment" && "Wohnung"}
                          {type === "house" && "Haus"}
                          {type === "multiFamily" && "Mehrfamilienhaus"}
                        </p>
                      </button>
                    )
                  )}
                </div>
              </div>
            </div>
          </Card>

          {/* Apartment Details */}
          <Card className="p-6">
            <h2 className="text-xl font-semibold mb-6 text-gray-900">
              Immobiliendetails
            </h2>

            <div className="space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label
                    htmlFor="subtype"
                    className="text-sm font-medium text-gray-700"
                  >
                    Untertyp
                  </Label>
                  <Input
                    id="subtype"
                    name="subtype"
                    type="text"
                    placeholder="z.B. Studio, 1-Zimmer"
                    value={formData.subtype}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>

                <div>
                  <Label
                    htmlFor="dealType"
                    className="text-sm font-medium text-gray-700"
                  >
                    Geschäftstyp <span className="text-red-500">*</span>
                  </Label>
                  <Select
                    value={dealType}
                    onValueChange={value => setDealType(value as any)}
                  >
                    <SelectTrigger className="mt-1">
                      <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                      <SelectItem value="sale">Verkauf</SelectItem>
                      <SelectItem value="rent">Miete</SelectItem>
                      <SelectItem value="saleAndRent">
                        Verkauf & Miete
                      </SelectItem>
                    </SelectContent>
                  </Select>
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label
                    htmlFor="buildingYear"
                    className="text-sm font-medium text-gray-700"
                  >
                    Baujahr
                  </Label>
                  <Input
                    id="buildingYear"
                    name="buildingYear"
                    type="number"
                    placeholder="z.B. 2010"
                    value={formData.buildingYear}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>

                <div>
                  <Label
                    htmlFor="renovationYear"
                    className="text-sm font-medium text-gray-700"
                  >
                    Renovierungsjahr
                  </Label>
                  <Input
                    id="renovationYear"
                    name="renovationYear"
                    type="number"
                    placeholder="z.B. 2020"
                    value={formData.renovationYear}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label
                    htmlFor="netLivingArea"
                    className="text-sm font-medium text-gray-700"
                  >
                    Nettowohnfläche (m²)
                  </Label>
                  <Input
                    id="netLivingArea"
                    name="netLivingArea"
                    type="number"
                    placeholder="z.B. 75"
                    value={formData.netLivingArea}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>

                <div>
                  <Label
                    htmlFor="energyLabel"
                    className="text-sm font-medium text-gray-700"
                  >
                    Energieeffizienzklasse
                  </Label>
                  <Select
                    value={formData.energyLabel}
                    onValueChange={value =>
                      handleSelectChange("energyLabel", value)
                    }
                  >
                    <SelectTrigger className="mt-1">
                      <SelectValue placeholder="Energieeffizienzklasse wählen" />
                    </SelectTrigger>
                    <SelectContent>
                      {ENERGY_LABELS.map(label => (
                        <SelectItem key={label} value={label}>
                          {label}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label
                    htmlFor="floorNumber"
                    className="text-sm font-medium text-gray-700"
                  >
                    Geschossnummer
                  </Label>
                  <Input
                    id="floorNumber"
                    name="floorNumber"
                    type="number"
                    placeholder="z.B. 3"
                    value={formData.floorNumber}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>

                <div>
                  <Label
                    htmlFor="numberOfFloors"
                    className="text-sm font-medium text-gray-700"
                  >
                    Anzahl der Geschosse
                  </Label>
                  <Input
                    id="numberOfFloors"
                    name="numberOfFloors"
                    type="number"
                    placeholder="z.B. 5"
                    value={formData.numberOfFloors}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label
                    htmlFor="numberOfRooms"
                    className="text-sm font-medium text-gray-700"
                  >
                    Anzahl der Zimmer
                  </Label>
                  <Input
                    id="numberOfRooms"
                    name="numberOfRooms"
                    type="number"
                    placeholder="z.B. 3"
                    value={formData.numberOfRooms}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>

                <div>
                  <Label
                    htmlFor="numberOfBathrooms"
                    className="text-sm font-medium text-gray-700"
                  >
                    Anzahl der Badezimmer
                  </Label>
                  <Input
                    id="numberOfBathrooms"
                    name="numberOfBathrooms"
                    type="number"
                    placeholder="z.B. 2"
                    value={formData.numberOfBathrooms}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label
                    htmlFor="balconyTerraceArea"
                    className="text-sm font-medium text-gray-700"
                  >
                    Balkon / Terrasse (m²)
                  </Label>
                  <Input
                    id="balconyTerraceArea"
                    name="balconyTerraceArea"
                    type="number"
                    placeholder="z.B. 10"
                    value={formData.balconyTerraceArea}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>

                <div>
                  <Label
                    htmlFor="gardenArea"
                    className="text-sm font-medium text-gray-700"
                  >
                    Gartenfläche (m²)
                  </Label>
                  <Input
                    id="gardenArea"
                    name="gardenArea"
                    type="number"
                    placeholder="z.B. 50"
                    value={formData.gardenArea}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label
                    htmlFor="garageSpaces"
                    className="text-sm font-medium text-gray-700"
                  >
                    Garagenplätze
                  </Label>
                  <Input
                    id="garageSpaces"
                    name="garageSpaces"
                    type="number"
                    placeholder="z.B. 1"
                    value={formData.garageSpaces}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>

                <div>
                  <Label
                    htmlFor="outdoorParkingSpaces"
                    className="text-sm font-medium text-gray-700"
                  >
                    Außenparkplätze
                  </Label>
                  <Input
                    id="outdoorParkingSpaces"
                    name="outdoorParkingSpaces"
                    type="number"
                    placeholder="z.B. 2"
                    value={formData.outdoorParkingSpaces}
                    onChange={handleInputChange}
                    className="mt-1"
                  />
                </div>
              </div>

              <div>
                <Label
                  htmlFor="heatingType"
                  className="text-sm font-medium text-gray-700"
                >
                  Heizungstyp
                </Label>
                <Select
                  value={formData.heatingType}
                  onValueChange={value =>
                    handleSelectChange("heatingType", value)
                  }
                >
                  <SelectTrigger className="mt-1">
                    <SelectValue placeholder="Heizungstyp wählen" />
                  </SelectTrigger>
                  <SelectContent>
                    {HEATING_TYPES.map(type => (
                      <SelectItem key={type} value={type}>
                        {type}
                      </SelectItem>
                    ))}
                  </SelectContent>
                </Select>
              </div>

              <div className="flex gap-6">
                <div className="flex items-center gap-2">
                  <Checkbox
                    id="isNewBuilding"
                    name="isNewBuilding"
                    checked={formData.isNewBuilding}
                    onCheckedChange={checked =>
                      setFormData(prev => ({
                        ...prev,
                        isNewBuilding: checked as boolean,
                      }))
                    }
                  />
                  <Label
                    htmlFor="isNewBuilding"
                    className="text-sm font-medium text-gray-700 cursor-pointer"
                  >
                    Neubau
                  </Label>
                </div>

                <div className="flex items-center gap-2">
                  <Checkbox
                    id="hasLift"
                    name="hasLift"
                    checked={formData.hasLift}
                    onCheckedChange={checked =>
                      setFormData(prev => ({
                        ...prev,
                        hasLift: checked as boolean,
                      }))
                    }
                  />
                  <Label
                    htmlFor="hasLift"
                    className="text-sm font-medium text-gray-700 cursor-pointer"
                  >
                    Aufzug
                  </Label>
                </div>
              </div>
            </div>
          </Card>

          {/* Quality and Condition */}
          <Card className="p-6">
            <h2 className="text-xl font-semibold mb-6 text-gray-900">
              Qualität und Zustand
            </h2>

            <div className="space-y-8">
              {/* Kitchen */}
              <div className="border-b pb-8 last:border-b-0">
                <div className="flex items-center gap-2 mb-4">
                  <Utensils className="w-5 h-5 text-gray-700" />
                  <h3 className="font-medium text-gray-900">Küche</h3>
                </div>
                <div className="space-y-4">
                  <StarRating
                    maxStars={4}
                    value={qualityRatings.kitchen.quality}
                    onChange={value =>
                      handleQualityChange("kitchen", "quality", value)
                    }
                    descriptions={KITCHEN_QUALITY_DESCRIPTIONS}
                    label="Qualität"
                  />
                  <StarRating
                    maxStars={3}
                    value={qualityRatings.kitchen.condition}
                    onChange={value =>
                      handleQualityChange("kitchen", "condition", value)
                    }
                    descriptions={CONDITION_DESCRIPTIONS}
                    label="Zustand"
                  />
                </div>
              </div>

              {/* Bathroom */}
              <div className="border-b pb-8 last:border-b-0">
                <div className="flex items-center gap-2 mb-4">
                  <Bath className="w-5 h-5 text-gray-700" />
                  <h3 className="font-medium text-gray-900">Badezimmer</h3>
                </div>
                <div className="space-y-4">
                  <StarRating
                    maxStars={4}
                    value={qualityRatings.bathroom.quality}
                    onChange={value =>
                      handleQualityChange("bathroom", "quality", value)
                    }
                    descriptions={BATHROOM_QUALITY_DESCRIPTIONS}
                    label="Qualität"
                  />
                  <StarRating
                    maxStars={3}
                    value={qualityRatings.bathroom.condition}
                    onChange={value =>
                      handleQualityChange("bathroom", "condition", value)
                    }
                    descriptions={CONDITION_DESCRIPTIONS}
                    label="Zustand"
                  />
                </div>
              </div>

              {/* Floor */}
              <div className="border-b pb-8 last:border-b-0">
                <div className="flex items-center gap-2 mb-4">
                  <Layers className="w-5 h-5 text-gray-700" />
                  <h3 className="font-medium text-gray-900">Fußboden</h3>
                </div>
                <div className="space-y-4">
                  <StarRating
                    maxStars={4}
                    value={qualityRatings.floor.quality}
                    onChange={value =>
                      handleQualityChange("floor", "quality", value)
                    }
                    descriptions={FLOOR_QUALITY_DESCRIPTIONS}
                    label="Qualität"
                  />
                  <StarRating
                    maxStars={3}
                    value={qualityRatings.floor.condition}
                    onChange={value =>
                      handleQualityChange("floor", "condition", value)
                    }
                    descriptions={CONDITION_DESCRIPTIONS}
                    label="Zustand"
                  />
                </div>
              </div>

              {/* Windows */}
              <div className="pb-0">
                <div className="flex items-center gap-2 mb-4">
                  <SquareStack className="w-5 h-5 text-gray-700" />
                  <h3 className="font-medium text-gray-900">Fenster</h3>
                </div>
                <div className="space-y-4">
                  <StarRating
                    maxStars={4}
                    value={qualityRatings.windows.quality}
                    onChange={value =>
                      handleQualityChange("windows", "quality", value)
                    }
                    descriptions={WINDOWS_QUALITY_DESCRIPTIONS}
                    label="Qualität"
                  />
                  <StarRating
                    maxStars={3}
                    value={qualityRatings.windows.condition}
                    onChange={value =>
                      handleQualityChange("windows", "condition", value)
                    }
                    descriptions={CONDITION_DESCRIPTIONS}
                    label="Zustand"
                  />
                </div>
              </div>
            </div>
          </Card>

          {/* Description and Price */}
          <Card className="p-6">
            <h2 className="text-xl font-semibold mb-6 text-gray-900">
              Beschreibung
            </h2>

            <div className="space-y-4">
              <div>
                <Label
                  htmlFor="askingPrice"
                  className="text-sm font-medium text-gray-700"
                >
                  Angebotspreis (EUR)
                </Label>
                <Input
                  id="askingPrice"
                  name="askingPrice"
                  type="number"
                  placeholder="z.B. 500000"
                  value={formData.askingPrice}
                  onChange={handleInputChange}
                  className="mt-1"
                />
              </div>

              <div>
                <Label
                  htmlFor="description"
                  className="text-sm font-medium text-gray-700"
                >
                  Beschreibung
                </Label>
                <Textarea
                  id="description"
                  name="description"
                  placeholder="Immobilienbeschreibung eingeben"
                  value={formData.description}
                  onChange={handleInputChange}
                  rows={4}
                  className="mt-1"
                />
              </div>

              <div>
                <Label
                  htmlFor="virtualTourLink"
                  className="text-sm font-medium text-gray-700"
                >
                  Virtueller Rundgang Link
                </Label>
                <Input
                  id="virtualTourLink"
                  name="virtualTourLink"
                  type="url"
                  placeholder="https://example.com/tour"
                  value={formData.virtualTourLink}
                  onChange={handleInputChange}
                  className="mt-1"
                />
              </div>
            </div>
          </Card>

          {/* Form Actions */}
          <div className="flex gap-4 justify-end">
            <Button
              type="button"
              variant="outline"
              onClick={() => navigate("/")}
              className="px-6"
            >
              Abbrechen
            </Button>
            <Button type="submit" disabled={isLoading} className="px-6">
              {isLoading ? (
                <>
                  <Loader2 className="mr-2 h-4 w-4 animate-spin" />
                  Wird erstellt...
                </>
              ) : (
                "Dossier erstellen"
              )}
            </Button>
          </div>
        </form>
      </div>
    </div>
  );
}
