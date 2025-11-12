import { useState } from "react";
import { Star } from "lucide-react";
import { cn } from "@/lib/utils";

interface StarRatingProps {
  maxStars: number;
  value: number;
  onChange: (value: number) => void;
  descriptions: { [key: number]: string };
  label?: string;
}

export function StarRating({
  maxStars,
  value,
  onChange,
  descriptions,
  label,
}: StarRatingProps) {
  const [hoveredStar, setHoveredStar] = useState<number | null>(null);

  const displayValue = hoveredStar !== null ? hoveredStar : value;
  const displayDescription =
    hoveredStar !== null
      ? descriptions[hoveredStar]
      : value > 0
        ? descriptions[value]
        : "";

  return (
    <div className="space-y-2">
      {label && (
        <label className="text-sm font-medium text-gray-700">{label}</label>
      )}
      <div className="flex items-start gap-4">
        <div className="flex gap-1">
          {Array.from({ length: maxStars }, (_, i) => i + 1).map(starValue => (
            <button
              key={starValue}
              type="button"
              onClick={() => onChange(starValue)}
              onMouseEnter={() => setHoveredStar(starValue)}
              onMouseLeave={() => setHoveredStar(null)}
              className="transition-transform hover:scale-110 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded"
            >
              <Star
                className={cn(
                  "w-8 h-8 transition-colors",
                  starValue <= displayValue
                    ? "fill-yellow-400 stroke-yellow-400"
                    : "fill-gray-200 stroke-gray-300"
                )}
              />
            </button>
          ))}
        </div>
        {displayDescription && (
          <div className="flex-1 text-sm text-gray-600 leading-relaxed pt-1 min-h-[2rem]">
            {displayDescription}
          </div>
        )}
      </div>
    </div>
  );
}
