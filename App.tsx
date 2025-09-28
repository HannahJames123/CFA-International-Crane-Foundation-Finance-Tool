// Fix: Added full content for App.tsx
import React, { useState, useEffect } from 'react';
import ChatWindow from './components/ChatWindow';
import SituationAnalysisPanel from './components/SituationAnalysisPanel';
import PlanningPanel from './components/PlanningPanel';
import { ChatMessage, SituationAnalysis, PlanningData } from './types';
import { generateSuggestions, brainstormActivities } from './services/geminiService';

const initialMessages: ChatMessage[] = [
  {
    id: 'intro',
    sender: 'bot',
    text: "Welcome! I'm Finley, your AI assistant for conservation finance. Let's start by filling out the Situation Analysis in Step 1. As you fill in the details, I'll provide some suggestions to help you. Let's begin with your name, email, country, organization, and a description of your site.",
  },
];

const App: React.FC = () => {
  const [messages, setMessages] = useState<ChatMessage[]>(initialMessages);
  const [currentStep, setCurrentStep] = useState('awaiting_user_info');
  const [analysisData, setAnalysisData] = useState<SituationAnalysis>({
    userName: '', email: '', country: '', organization: '', siteDescription: '',
    naturalAssets: [], ecosystemServices: [], outcomes: [], threats: [], stakeholders: [],
  });
  const [planningData, setPlanningData] = useState<PlanningData>({
    outcomes: [],
  });
  const [selectedItems, setSelectedItems] = useState<string[]>([]);
  const [activePanel, setActivePanel] = useState<'analysis' | 'planning'>('analysis');

  const addMessage = (message: Omit<ChatMessage, 'id'>) => {
    setMessages(prev => [...prev, { ...message, id: Date.now().toString() }]);
  };

  const updateLastBotMessage = (update: Partial<ChatMessage>) => {
    setMessages(prev => {
      const lastMsgIndex = prev.map(m => m.sender).lastIndexOf('bot');
      if (lastMsgIndex === -1) return prev;
      const newMessages = [...prev];
      newMessages[lastMsgIndex] = { ...newMessages[lastMsgIndex], ...update };
      return newMessages;
    });
  };

  const handleNextStep = (nextStep: string) => {
    setCurrentStep(nextStep);
  };
  
  useEffect(() => {
    const runConversationFlow = async () => {
        if (currentStep === 'awaiting_natural_assets' && analysisData.siteDescription && analysisData.country) {
            addMessage({ sender: 'bot', text: 'Great! Now, what are the top 5 natural assets at your site? I can give you some ideas.', isLoading: true });
            const suggestions = await generateSuggestions('Natural Assets', analysisData);
            updateLastBotMessage({ isLoading: false, suggestions });
        } else if (currentStep === 'awaiting_ecosystem_services' && analysisData.naturalAssets.length > 0) {
            addMessage({ sender: 'bot', text: 'Excellent. What are the key ecosystem services these assets provide? Here are some suggestions.', isLoading: true });
            const suggestions = await generateSuggestions('Ecosystem Services', analysisData);
            updateLastBotMessage({ isLoading: false, suggestions });
        } else if (currentStep === 'awaiting_outcomes' && analysisData.ecosystemServices.length > 0) {
            addMessage({ sender: 'bot', text: 'Got it. Now, what are the top 5 conservation outcomes you are aiming for?', isLoading: true });
            const suggestions = await generateSuggestions('Conservation Outcomes', analysisData);
            updateLastBotMessage({ isLoading: false, suggestions });
        } else if (currentStep === 'awaiting_threats' && analysisData.outcomes.length > 0) {
            addMessage({ sender: 'bot', text: 'Okay. What are the main threats and drivers affecting these assets and services? Here are some ideas.', isLoading: true });
            const suggestions = await generateSuggestions('Threats & Drivers', analysisData);
            updateLastBotMessage({ isLoading: false, suggestions });
        } else if (currentStep === 'awaiting_stakeholders' && analysisData.threats.length > 0) {
            addMessage({ sender: 'bot', text: 'Almost done with Step 1. Who are the key stakeholders involved?', isLoading: true });
            const suggestions = await generateSuggestions('Key Stakeholders', analysisData);
            updateLastBotMessage({ isLoading: false, suggestions });
        } else if (currentStep === 'situation_analysis_done' && analysisData.stakeholders.length > 0) {
            if (messages[messages.length-1]?.text.includes("Fantastic!")) return;
            addMessage({ sender: 'bot', text: "Fantastic! You've completed the Situation Analysis. You can now proceed to Step 2: Planning." });
        } else if (currentStep === 'planning_intro') {
            setActivePanel('planning');
            setPlanningData({
              outcomes: analysisData.outcomes.map(o => ({ outcome: o, activities: [] }))
            });
            addMessage({ sender: 'bot', text: "Welcome to Step 2: Planning. I've populated the planning panel with the outcomes you identified. For each one, let's define the activities needed. I can help you brainstorm ideas." });
            setCurrentStep('planning_activities');
        }
    };
    runConversationFlow();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [currentStep]);


  useEffect(() => {
    if (activePanel !== 'analysis') return;

    if (!analysisData.country || !analysisData.siteDescription) setCurrentStep('awaiting_user_info');
    else if (analysisData.naturalAssets.length === 0) setCurrentStep('awaiting_natural_assets');
    else if (analysisData.ecosystemServices.length === 0) setCurrentStep('awaiting_ecosystem_services');
    else if (analysisData.outcomes.length === 0) setCurrentStep('awaiting_outcomes');
    else if (analysisData.threats.length === 0) setCurrentStep('awaiting_threats');
    else if (analysisData.stakeholders.length === 0) setCurrentStep('awaiting_stakeholders');
    else setCurrentStep('situation_analysis_done');

  }, [analysisData, activePanel]);

  const handleSuggestionClick = (suggestion: string, type: string) => {
    if (selectedItems.includes(suggestion)) {
      // Deselect
      setSelectedItems(prev => prev.filter(item => item !== suggestion));
      setAnalysisData(prev => ({
        ...prev,
        [type]: (prev[type as keyof SituationAnalysis] as string[]).filter(item => item !== suggestion),
      }));
    } else {
      // Select
      const currentItems = analysisData[type as keyof SituationAnalysis] as string[];
      const maxItems: { [key: string]: number } = { naturalAssets: 5, ecosystemServices: 5, outcomes: 5, threats: 10, stakeholders: 10 };
      if (currentItems.length < (maxItems[type] || Infinity)) {
        setSelectedItems(prev => [...prev, suggestion]);
        setAnalysisData(prev => ({
          ...prev,
          [type]: [...currentItems, suggestion],
        }));
      }
    }
  };
  
  const handleBrainstormActivities = async (outcome: string) => {
     addMessage({ sender: 'user', text: `Brainstorm activities for "${outcome}"`});
     addMessage({ sender: 'bot', text: `Okay, brainstorming activities for: "${outcome}"...`, isLoading: true });
     const activities = await brainstormActivities(outcome, analysisData);
     if (activities.length > 0) {
        const suggestionText = `Here are some ideas for activities related to "${outcome}":\n\n- ${activities.join('\n- ')}\n\nYou can add these to your plan.`
        updateLastBotMessage({ isLoading: false, text: suggestionText });
     } else {
        updateLastBotMessage({ isLoading: false, text: `Sorry, I couldn't come up with specific activities for "${outcome}" right now. You can try adding some manually based on your expertise.` });
     }
  };

  return (
    <div className="flex h-screen bg-slate-900 font-sans">
      <div className="w-1/2 h-full border-r border-slate-700 overflow-y-auto">
        {activePanel === 'analysis' ? (
          <SituationAnalysisPanel 
            analysisData={analysisData}
            setAnalysisData={setAnalysisData}
            onNextStep={handleNextStep}
            currentStep={currentStep}
          />
        ) : (
          <PlanningPanel 
            planningData={planningData}
            setPlanningData={setPlanningData}
            onBrainstormActivities={handleBrainstormActivities}
          />
        )}
      </div>
      <div className="w-1/2 h-full">
        <ChatWindow 
          messages={messages} 
          onSuggestionClick={handleSuggestionClick}
          currentStep={currentStep}
          selectedItems={selectedItems}
        />
      </div>
    </div>
  );
};

export default App;
