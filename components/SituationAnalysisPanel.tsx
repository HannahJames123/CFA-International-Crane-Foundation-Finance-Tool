import React from 'react';
// Fix: Correct import path to `../types` to resolve module not found error.
import { SituationAnalysis } from '../types';

interface EditableListSectionProps {
  title: string;
  items: string[];
  placeholder: string;
  onItemsChange: (items: string[]) => void;
  maxItems?: number;
}

const EditableListSection: React.FC<EditableListSectionProps> = ({ title, items, placeholder, onItemsChange, maxItems }) => {
  const handleItemChange = (index: number, value: string) => {
    const newItems = [...items];
    newItems[index] = value;
    onItemsChange(newItems);
  };

  const handleAddItem = () => {
    if (!maxItems || items.length < maxItems) {
      onItemsChange([...items, '']);
    }
  };

  const handleRemoveItem = (index: number) => {
    const newItems = items.filter((_, i) => i !== index);
    onItemsChange(newItems);
  };

  return (
    <div>
      <label className="block text-sm font-medium text-slate-300">{title} {maxItems ? `(Top ${maxItems})` : ''}</label>
      <div className="mt-1 space-y-2">
        {items.map((item, index) => (
          <div key={index} className="flex items-center gap-2">
            <input
              type="text"
              value={item}
              onChange={(e) => handleItemChange(index, e.target.value)}
              placeholder={placeholder}
              className="w-full bg-slate-700 border border-slate-600 rounded-md shadow-sm p-1.5 text-sm focus:ring-green-500 focus:border-green-500"
            />
            <button onClick={() => handleRemoveItem(index)} className="text-red-500 hover:text-red-400 p-1">&times;</button>
          </div>
        ))}
        {(!maxItems || items.length < maxItems) && (
          <button onClick={handleAddItem} className="text-sm text-green-400 hover:text-green-300">+ Add Item</button>
        )}
      </div>
    </div>
  );
};


interface SituationAnalysisPanelProps {
  analysisData: SituationAnalysis;
  setAnalysisData: React.Dispatch<React.SetStateAction<SituationAnalysis>>;
  onNextStep: (nextStep: any) => void;
  currentStep: string;
}

const SituationAnalysisPanel: React.FC<SituationAnalysisPanelProps> = ({ analysisData, setAnalysisData, onNextStep, currentStep }) => {
    
  const handleInputChange = (field: keyof SituationAnalysis, value: any) => {
    setAnalysisData(prev => ({ ...prev, [field]: value }));
  };

  const sections = [
    { title: 'Natural Assets', key: 'naturalAssets', placeholder: 'e.g., Coral Reefs', max: 5, step: 'awaiting_natural_assets' },
    { title: 'Ecosystem Services', key: 'ecosystemServices', placeholder: 'e.g., Coastal Protection', max: 5, step: 'awaiting_ecosystem_services' },
    { title: 'Conservation Outcomes', key: 'outcomes', placeholder: 'e.g., Improved Marine Biodiversity', max: 5, step: 'awaiting_outcomes' },
    { title: 'Threats & Drivers', key: 'threats', placeholder: 'e.g., Overfishing', max: 10, step: 'awaiting_threats' },
    { title: 'Key Stakeholders', key: 'stakeholders', placeholder: 'e.g., Local Fishing Communities', max: 10, step: 'awaiting_stakeholders' },
  ];

  return (
    <div className="h-full flex flex-col p-3 bg-slate-800 text-slate-100 space-y-3 overflow-y-auto">
      <h2 className="text-lg font-bold text-green-400">Step 1: Situation Analysis</h2>
      
      <div className="space-y-2">
        <div>
          <label className="block text-sm font-medium text-slate-300">Your Name</label>
          <input type="text" value={analysisData.userName} onChange={e => handleInputChange('userName', e.target.value)} className="w-full bg-slate-700 border border-slate-600 rounded-md shadow-sm p-1.5 text-sm" />
        </div>
         <div>
          <label className="block text-sm font-medium text-slate-300">Email (for PDF report)</label>
          <input type="email" value={analysisData.email} onChange={e => handleInputChange('email', e.target.value)} className="w-full bg-slate-700 border border-slate-600 rounded-md shadow-sm p-1.5 text-sm" />
        </div>
        <div>
          <label className="block text-sm font-medium text-slate-300">Country</label>
          <input type="text" value={analysisData.country} onChange={e => handleInputChange('country', e.target.value)} className="w-full bg-slate-700 border border-slate-600 rounded-md shadow-sm p-1.5 text-sm" />
        </div>
        <div>
          <label className="block text-sm font-medium text-slate-300">Organization</label>
          <input type="text" value={analysisData.organization} onChange={e => handleInputChange('organization', e.target.value)} className="w-full bg-slate-700 border border-slate-600 rounded-md shadow-sm p-1.5 text-sm" />
        </div>
        <div>
          <label className="block text-sm font-medium text-slate-300">Site of Interest Description</label>
          <textarea value={analysisData.siteDescription} onChange={e => handleInputChange('siteDescription', e.target.value)} rows={4} className="w-full bg-slate-700 border border-slate-600 rounded-md shadow-sm p-1.5 text-sm" />
        </div>
      </div>
      
      <hr className="border-slate-600" />
      
      <div className="space-y-3">
        {sections.map(section => (
           <EditableListSection
              key={section.key}
              title={section.title}
              items={analysisData[section.key as keyof SituationAnalysis] as string[]}
              onItemsChange={items => handleInputChange(section.key as keyof SituationAnalysis, items)}
              placeholder={section.placeholder}
              maxItems={section.max}
            />
        ))}
      </div>
       {currentStep === 'situation_analysis_done' && (
        <button 
          onClick={() => onNextStep('planning_intro')}
          className="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors"
        >
          Next Section: Planning
        </button>
      )}

    </div>
  );
};

export default SituationAnalysisPanel;