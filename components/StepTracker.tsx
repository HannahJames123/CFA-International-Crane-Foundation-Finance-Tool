// Fix: Added placeholder content for StepTracker.tsx
import React from 'react';

interface StepTrackerProps {
  currentStep: number;
  totalSteps: number;
  stepNames: string[];
}

const StepTracker: React.FC<StepTrackerProps> = ({ currentStep, totalSteps, stepNames }) => {
  return (
    <div className="flex items-center justify-center p-4">
      {stepNames.map((name, index) => (
        <React.Fragment key={index}>
          <div className="flex items-center">
            <div className={`w-8 h-8 rounded-full flex items-center justify-center ${index + 1 <= currentStep ? 'bg-green-500 text-white' : 'bg-slate-700 text-slate-300'}`}>
              {index + 1}
            </div>
            <div className={`ml-2 ${index + 1 <= currentStep ? 'text-green-400' : 'text-slate-400'}`}>{name}</div>
          </div>
          {index < totalSteps - 1 && <div className="flex-auto border-t-2 mx-4 border-slate-700"></div>}
        </React.Fragment>
      ))}
    </div>
  );
};

export default StepTracker;
