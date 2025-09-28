import React from 'react';

interface SuggestionChipProps {
  text: string;
  onClick: (text: string) => void;
  isSelected: boolean;
}

export const SuggestionChip: React.FC<SuggestionChipProps> = ({ text, onClick, isSelected }) => {
  return (
    <button
      onClick={() => onClick(text)}
      className={`
        px-4 py-1.5 m-1 text-sm border
        rounded-lg shadow-sm transition-colors duration-200
        ${isSelected
          ? 'bg-green-600 text-white border-green-700'
          : 'bg-slate-700 text-slate-200 border-slate-600 hover:bg-slate-600 hover:border-slate-500'
        }
      `}
    >
      {text}
    </button>
  );
};
