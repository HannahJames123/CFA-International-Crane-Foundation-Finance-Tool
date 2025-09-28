import React, { useRef, useEffect } from 'react';
// Fix: Correct import path to `../types` to resolve module not found error.
import { ChatMessage } from '../types';
import { SpinnerIcon, FinleyIcon } from './icons';
import { SuggestionChip } from './SuggestionChip';

interface ChatWindowProps {
  messages: ChatMessage[];
  onSuggestionClick: (suggestion: string, type: string) => void;
  currentStep: string;
  selectedItems: string[];
}

const ChatWindow: React.FC<ChatWindowProps> = ({ messages, onSuggestionClick, currentStep, selectedItems }) => {
  const messagesEndRef = useRef<HTMLDivElement>(null);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  useEffect(scrollToBottom, [messages]);
  
  const getSuggestionType = (step: string) => {
    switch(step) {
      case 'awaiting_natural_assets': return 'naturalAssets';
      case 'awaiting_ecosystem_services': return 'ecosystemServices';
      case 'awaiting_outcomes': return 'outcomes';
      case 'awaiting_threats': return 'threats';
      case 'awaiting_stakeholders': return 'stakeholders';
      case 'planning_activities': return 'activities';
      default: return '';
    }
  };

  return (
    <div className="flex flex-col h-full bg-slate-900 text-slate-100">
      <div className="flex items-center p-3 border-b border-slate-700">
        <FinleyIcon />
        <h2 className="text-lg font-semibold ml-3">Finley, your Conservation Finance Assistant</h2>
      </div>
      <div className="flex-1 p-3 overflow-y-auto space-y-4">
        {messages.map((msg) => (
          <div key={msg.id} className={`flex items-end gap-2 ${msg.sender === 'user' ? 'justify-end' : 'justify-start'}`}>
            {msg.sender === 'bot' && <div className="w-10 h-10"><FinleyIcon /></div>}
            <div
              className={`rounded-xl px-3 py-2 max-w-[85%] whitespace-pre-wrap ${
                msg.sender === 'user'
                  ? 'bg-green-600 text-white'
                  : 'bg-slate-700 text-slate-200'
              }`}
            >
              {msg.text}
              {msg.isLoading && <SpinnerIcon />}
              {msg.suggestions && (
                <div className="mt-2 flex flex-wrap">
                  {msg.suggestions.map((s, i) => (
                    <SuggestionChip 
                      key={i} 
                      text={s} 
                      onClick={(text) => onSuggestionClick(text, getSuggestionType(currentStep))}
                      isSelected={selectedItems.includes(s)}
                    />
                  ))}
                </div>
              )}
            </div>
          </div>
        ))}
        <div ref={messagesEndRef} />
      </div>
    </div>
  );
};

export default ChatWindow;