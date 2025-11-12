import { Button } from "@/components/ui/button";
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@/components/ui/card";
import { useLocation } from "wouter";

export default function Confirmation() {
  const [, navigate] = useLocation();

  const handleCreateAnother = () => {
    navigate("/dossier/create");
  };

  return (
    <div className="container mx-auto py-8">
      <Card className="max-w-2xl mx-auto">
        <CardHeader>
          <CardTitle>Vielen Dank für Ihre Einreichung!</CardTitle>
          <CardDescription>
            Ihre Immobilienbewertung wurde erfolgreich übermittelt.
          </CardDescription>
        </CardHeader>
        <CardContent className="space-y-6">
          <div className="text-center py-4">
            <p className="text-lg text-gray-700">
              Wir haben Ihre Daten erhalten und werden uns in Kürze bei Ihnen
              melden.
            </p>
            <p className="text-md text-gray-600 mt-4">
              Eine Kopie der übermittelten Daten wurde an
              timo.blum@bts-steuer.de gesendet.
            </p>
          </div>

          <div className="flex justify-center pt-4">
            <Button onClick={handleCreateAnother} size="lg">
              Weitere Bewertung erstellen
            </Button>
          </div>
        </CardContent>
      </Card>
    </div>
  );
}
