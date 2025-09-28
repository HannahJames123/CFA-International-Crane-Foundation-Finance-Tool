import React, { useState } from 'react';
// Fix: Correct import path to `../types` to resolve module not found error.
import { PlanningData, OutcomePlan } from '../types';

interface OutcomeAccordionProps {
    outcomePlan: OutcomePlan;
    onUpdate: (updatedPlan: OutcomePlan) => void;
    onBrainstorm: (outcome: string) => void;
}

const OutcomeAccordion: React.FC<OutcomeAccordionProps> = ({ outcomePlan, onUpdate, onBrainstorm }) => {
    const [isOpen, setIsOpen] = useState(false);

    const handleActivityChange = (index: number, field: string, value: string) => {
        const newActivities = [...outcomePlan.activities];
        newActivities[index] = { ...newActivities[index], [field]: value };
        onUpdate({ ...outcomePlan, activities: newActivities });
    };

    const addActivity = () => {
        const newActivity = { id: Date.now().toString(), name: '', keyActors: '', historicalBudget: '', optimalBudget: '', financeSources: '' };
        onUpdate({ ...outcomePlan, activities: [...outcomePlan.activities, newActivity] });
    };
    
    return (
        <div className="bg-slate-700 rounded-lg">
            <button onClick={() => setIsOpen(!isOpen)} className="w-full text-left p-3 font-semibold flex justify-between items-center">
                <span>{outcomePlan.outcome}</span>
                <span>{isOpen ? '−' : '+'}</span>
            </button>
            {isOpen && (
                <div className="p-3 border-t border-slate-600 space-y-3">
                    <button onClick={() => onBrainstorm(outcomePlan.outcome)} className="text-sm text-green-400 hover:text-green-300 mb-2">
                        Need ideas? Let Finley brainstorm some activities.
                    </button>
                    {outcomePlan.activities.map((activity, index) => (
                        <div key={activity.id} className="p-2 border border-slate-600 rounded-md space-y-1 text-sm">
                             <input type="text" placeholder="Activity Name" value={activity.name} onChange={(e) => handleActivityChange(index, 'name', e.target.value)} className="w-full bg-slate-600 p-1 rounded" />
                             <input type="text" placeholder="Key Actor(s)" value={activity.keyActors} onChange={(e) => handleActivityChange(index, 'keyActors', e.target.value)} className="w-full bg-slate-600 p-1 rounded" />
                             <div className="flex gap-2">
                                <input type="text" placeholder="Hist. Budget" value={activity.historicalBudget} onChange={(e) => handleActivityChange(index, 'historicalBudget', e.target.value)} className="w-1/2 bg-slate-600 p-1 rounded" />
                                <input type="text" placeholder="Optimal Budget" value={activity.optimalBudget} onChange={(e) => handleActivityChange(index, 'optimalBudget', e.target.value)} className="w-1/2 bg-slate-600 p-1 rounded" />
                             </div>
                             <input type="text" placeholder="Finance Source(s)" value={activity.financeSources} onChange={(e) => handleActivityChange(index, 'financeSources', e.target.value)} className="w-full bg-slate-600 p-1 rounded" />
                        </div>
                    ))}
                    <button onClick={addActivity} className="text-sm text-green-400 hover:text-green-300">+ Add Activity</button>
                </div>
            )}
        </div>
    );
};


interface PlanningPanelProps {
  planningData: PlanningData;
  setPlanningData: React.Dispatch<React.SetStateAction<PlanningData>>;
  onBrainstormActivities: (outcome: string) => void;
}

const PlanningPanel: React.FC<PlanningPanelProps> = ({ planningData, setPlanningData, onBrainstormActivities }) => {
    const handleUpdateOutcomePlan = (index: number, updatedPlan: OutcomePlan) => {
        const newPlanningData = { ...planningData };
        newPlanningData.outcomes[index] = updatedPlan;
        setPlanningData(newPlanningData);
    };

    return (
        <div className="h-full flex flex-col p-3 bg-slate-800 text-slate-100 space-y-3 overflow-y-auto">
            <h2 className="text-lg font-bold text-green-400">Step 2: Planning</h2>
            <p className="text-sm text-slate-400">For each outcome from Step 1, outline the primary activities, budgets, and finance sources needed to achieve them.</p>

            <div className="space-y-2">
                {planningData.outcomes.map((outcomePlan, index) => (
                    <OutcomeAccordion 
                        key={outcomePlan.outcome}
                        outcomePlan={outcomePlan}
                        onUpdate={(updatedPlan) => handleUpdateOutcomePlan(index, updatedPlan)}
                        onBrainstorm={onBrainstormActivities}
                    />
                ))}
            </div>
        </div>
    );
};

export default PlanningPanel;